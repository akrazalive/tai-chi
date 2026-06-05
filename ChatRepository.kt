package com.app.sensys.sharedLogic.chat

import android.util.Log
import com.google.firebase.database.DataSnapshot
import com.google.firebase.database.DatabaseError
import com.google.firebase.database.DatabaseReference
import com.google.firebase.database.FirebaseDatabase
import com.google.firebase.database.ServerValue
import com.google.firebase.database.ValueEventListener
import com.google.firebase.storage.FirebaseStorage
import com.google.firebase.storage.StorageReference
import kotlinx.coroutines.tasks.await
import com.app.sensys.common.dialogue.UiState
import com.app.sensys.di.SharedPreferenceManager
import com.app.sensys.extensionFunctions.handleNull
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.channels.awaitClose
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.callbackFlow
import kotlinx.coroutines.flow.flow
import kotlinx.coroutines.launch
import java.util.UUID

actual interface ChatRepository {
    actual suspend fun getFirstMessages(userId: String): Flow<UiState<List<ChatModel>>>
    actual suspend fun getOtherUserDetails(userId: String): Flow<UiState<LastMessageModel>>
    actual suspend fun updateUserProfile(currentUserProfile: CurrentUserProfile)
    actual suspend fun updateLastMessage(lastMessageModel: LastMessageModel)
    actual suspend fun sendTextMessage(message: String, userId: String)
    actual suspend fun sendImageMessage(imageBytes: ByteArray, userId: String, onProgress: (Double) -> Unit): Flow<UiState<String>>
    actual suspend fun allSeen(userId: String)
    actual suspend fun listenForNewMessages(userId: String): Flow<UiState<List<ChatModel>>>
    actual suspend fun getCustomerServiceChats(): Flow<UiState<List<LastMessageModel>>>
}

actual class ChatImpl(
    private val firestore: FirebaseDatabase,
    private val sharedPreferenceManager: SharedPreferenceManager
) :
    ChatRepository {
    
    // Use explicit bucket URL from google-services.json
    private val storage = FirebaseStorage.getInstance("gs://sensys-e3b4a.firebasestorage.app")

    fun getCurrentChatNode(otherUserId: String): DatabaseReference? {
        val isLoggedIn = sharedPreferenceManager.isLoggedIn
        if (!isLoggedIn) {
            return null
        }
        val currentUserId = sharedPreferenceManager.getCurrentUser()?.id?.handleNull() ?: return null
        if (otherUserId.isBlank()) {
            return null
        }
        // Create chat node by sorting IDs
        val listOfIds = listOf(otherUserId, currentUserId).sorted()
        val chatNode = "${listOfIds.first()}_${listOfIds.last()}"
        return firestore.getReference("${ChatConstants.chatMessageNode}/${chatNode}")
    }

    fun isSent(senderId: String): Boolean {
        val currentUserId = sharedPreferenceManager.getCurrentUser()?.id?.handleNull() ?: return false
        return senderId == currentUserId
    }

    override suspend fun updateUserProfile(currentUserProfile: CurrentUserProfile) {
        val currentUserId = sharedPreferenceManager.getCurrentUser()?.id?.handleNull() ?: return
        currentUserProfile.let {
            val map = HashMap<String, Any>()
            map[ChatConstants.userName] = currentUserProfile.userName.handleNull()
            map[ChatConstants.userImage] = currentUserProfile.userImage
            firestore.getReference("${ChatConstants.chatUserNodeDetails}/${currentUserProfile.userId}")
                .updateChildren(map)
        }
        sharedPreferenceManager.getCurrentUser()?.let { user ->
            val map = HashMap<String, Any>()
            map[ChatConstants.userName] = user.name.handleNull()
            map[ChatConstants.userImage] = user.userImageUrl.handleNull()
            firestore.getReference("${ChatConstants.chatUserNodeDetails}/${currentUserId}")
                .updateChildren(map)
        }
    }

    override suspend fun updateLastMessage(lastMessageModel: LastMessageModel) {
        val currentUserId = sharedPreferenceManager.getCurrentUser()?.id?.handleNull() ?: return
        val map = HashMap<String, Any>()
        map[ChatConstants.userName] = lastMessageModel.userName
        map[ChatConstants.userImage] = lastMessageModel.userImage
        firestore.getReference("${ChatConstants.lastMessagesNode}/${currentUserId}/${lastMessageModel.userId}")
            .updateChildren(map)
    }

    override suspend fun getOtherUserDetails(userId: String): Flow<UiState<LastMessageModel>> =
        callbackFlow {
            val currentUserId = sharedPreferenceManager.getCurrentUser()?.id?.handleNull()
            if (currentUserId == null) {
                awaitClose {}
                return@callbackFlow
            }
            val baseLink =
                firestore.getReference("${ChatConstants.lastMessagesNode}/${currentUserId}/${userId}")
            val listener = object : ValueEventListener {
                override fun onDataChange(snapshot: DataSnapshot) {
                    CoroutineScope(Dispatchers.IO).launch {
                        try {
                            snapshot.getValue(LastMessageModel::class.java)?.let {
                                trySend(UiState.Success(it))
                            }
                        } catch (e: Exception) {
                            e.printStackTrace()
                        }
                    }
                }

                override fun onCancelled(error: DatabaseError) {
                    println("Firebase error: ${error.message}")
                }
            }
            val registration = baseLink.addValueEventListener(listener)
            awaitClose {
                baseLink.removeEventListener(listener)
            }
        }

    override suspend fun getFirstMessages(userId: String): Flow<UiState<List<ChatModel>>> =
        callbackFlow {
            val baseLink = getCurrentChatNode(otherUserId = userId)
            if (baseLink == null) {
                trySend(UiState.Success(emptyList()))
                awaitClose {}
                return@callbackFlow
            }
            val listener = object : ValueEventListener {
                override fun onDataChange(snapshot: DataSnapshot) {
                    CoroutineScope(Dispatchers.IO).launch {
                        val allMessages = ArrayList<ChatModel>()
                        snapshot.children.forEach {
                            it?.let { snapSingle ->
                                try {
                                    snapSingle.getValue(ChatModel::class.java)?.let {
                                        it.nodeKey = snapSingle.key.toString()
                                        it.isSent = isSent(it.senderId)
                                        allMessages.add(0, it)
                                    }
                                } catch (e: Exception) {
                                    e.message
                                }
                            }
                        }
                        trySend(UiState.Success(allMessages))
                    }
                }

                override fun onCancelled(error: DatabaseError) {
                    println("Firebase error: ${error.message}")
                }
            }
            val registration = baseLink.addValueEventListener(listener)
            awaitClose {
                baseLink.removeEventListener(listener)
            }
        }

    override suspend fun listenForNewMessages(userId: String): Flow<UiState<List<ChatModel>>> =
        getFirstMessages(userId)

    override suspend fun sendTextMessage(message: String, userId: String) {
        val currentUserId = sharedPreferenceManager.getCurrentUser()?.id?.handleNull() ?: return
        val user = sharedPreferenceManager.getCurrentUser()

        val messageType = ChatConstants.MessageTypes.text.name
        val hashMap = HashMap<String, Any>()
        hashMap[userId] = true
        hashMap[currentUserId] = true
        hashMap[ChatConstants.messageContent] = message
        hashMap[ChatConstants.messageType] = messageType
        hashMap[ChatConstants.receiverId] = userId
        hashMap[ChatConstants.senderId] = currentUserId
        hashMap[ChatConstants.timestamp] = ServerValue.TIMESTAMP
        hashMap[ChatConstants.isSeen] = false

        val messageNode = getCurrentChatNode(otherUserId = userId)?.push()
        messageNode?.setValue(hashMap)

        val lastMessage = HashMap<String, Any>()
        lastMessage[ChatConstants.timestamp] = ServerValue.TIMESTAMP
        lastMessage[ChatConstants.lastMsg] = message
        lastMessage[ChatConstants.userId] = userId
        lastMessage[ChatConstants.isSeen] = false
        lastMessage[ChatConstants.messageType] = messageType

        firestore.getReference("${ChatConstants.lastMessagesNode}/${currentUserId}/${userId}")
            .updateChildren(lastMessage)

        val secondUserLast = HashMap<String, Any>()
        secondUserLast[ChatConstants.timestamp] = ServerValue.TIMESTAMP
        secondUserLast[ChatConstants.lastMsg] = message
        secondUserLast[ChatConstants.userId] = currentUserId
        secondUserLast[ChatConstants.userName] = user?.name.handleNull()
        secondUserLast[ChatConstants.userImage] = user?.userImageUrl.handleNull()
        secondUserLast[ChatConstants.isSeen] = false
        secondUserLast[ChatConstants.messageType] = messageType
        secondUserLast[ChatConstants.unSeen] = ServerValue.increment(1)

        firestore.getReference("${ChatConstants.lastMessagesNode}/${userId}/${currentUserId}")
            .updateChildren(secondUserLast)
    }

    override suspend fun allSeen(userId: String) {
        val currentUserId = sharedPreferenceManager.getCurrentUser()?.id?.handleNull() ?: return
        val hashMap = HashMap<String, Any>()
        hashMap[ChatConstants.userId] = userId
        hashMap[ChatConstants.unSeen] = 0
        firestore.getReference("${ChatConstants.lastMessagesNode}/${currentUserId}/${userId}")
            .updateChildren(hashMap)
        
        // Mark all messages as read
        val conversationRef = getCurrentChatNode(otherUserId = userId)
        conversationRef?.orderByChild(ChatConstants.isSeen)?.equalTo(false)?.get()
            ?.addOnSuccessListener {
                val map: MutableMap<String, Any> = HashMap()
                it.children.forEach { snapSingle ->
                    snapSingle.getValue(ChatModel::class.java)?.let {
                        if (!isSent(it.senderId)) {
                            map["/${it.nodeKey}/${ChatConstants.isSeen}"] = true
                        }
                    }
                }
                conversationRef.updateChildren(map)
            }
    }

    override suspend fun sendImageMessage(imageBytes: ByteArray, userId: String, onProgress: (Double) -> Unit): Flow<UiState<String>> = flow {
        val currentUserId = sharedPreferenceManager.getCurrentUser()?.id?.handleNull() ?: run {
            emit(UiState.Failure("User not logged in"))
            return@flow
        }

        try {
            emit(UiState.Loading)
            
            // Create unique filename
            val fileName = "${UUID.randomUUID()}.jpg"
            val storageRef = storage.reference.child("${ChatConstants.chatImagesPath}/${currentUserId}/${fileName}")
            
            // Upload image with metadata
            val metadata = com.google.firebase.storage.StorageMetadata.Builder()
                .setContentType("image/jpeg")
                .build()
            
            val uploadTask = storageRef.putBytes(imageBytes, metadata)
            
            // Monitor upload progress
            uploadTask.addOnProgressListener { taskSnapshot ->
                val progress = (100.0 * taskSnapshot.bytesTransferred) / taskSnapshot.totalByteCount
                onProgress(progress)
            }
            
            // Wait for upload to complete
            val taskSnapshot = uploadTask.await()
            if (!taskSnapshot.task.isSuccessful) {
                val error = taskSnapshot.task.exception ?: Exception("Upload failed")
                emit(UiState.Failure("Failed to upload image: ${error.message}"))
                return@flow
            }
            
            // Get download URL
            val downloadUrl = taskSnapshot.storage.downloadUrl.await().toString()
            
            // Send message with image URL
            val messageType = ChatConstants.MessageTypes.image.name
            val hashMap = HashMap<String, Any>()
            hashMap[userId] = true
            hashMap[currentUserId] = true
            hashMap[ChatConstants.messageContent] = ""
            hashMap[ChatConstants.messageType] = messageType
            hashMap[ChatConstants.file_path] = downloadUrl
            hashMap[ChatConstants.receiverId] = userId
            hashMap[ChatConstants.senderId] = currentUserId
            hashMap[ChatConstants.timestamp] = ServerValue.TIMESTAMP
            hashMap[ChatConstants.isSeen] = false

            val messageNode = getCurrentChatNode(otherUserId = userId)?.push()
            messageNode?.setValue(hashMap)

            // Update last message
            val lastMessage = HashMap<String, Any>()
            lastMessage[ChatConstants.timestamp] = ServerValue.TIMESTAMP
            lastMessage[ChatConstants.lastMsg] = "📷 Image"
            lastMessage[ChatConstants.userId] = userId
            lastMessage[ChatConstants.isSeen] = false
            lastMessage[ChatConstants.messageType] = messageType

            firestore.getReference("${ChatConstants.lastMessagesNode}/${currentUserId}/${userId}")
                .updateChildren(lastMessage)

            val secondUserLast = HashMap<String, Any>()
            secondUserLast[ChatConstants.timestamp] = ServerValue.TIMESTAMP
            secondUserLast[ChatConstants.lastMsg] = "📷 Image"
            secondUserLast[ChatConstants.userId] = currentUserId
            val user = sharedPreferenceManager.getCurrentUser()
            secondUserLast[ChatConstants.userName] = user?.name.handleNull()
            secondUserLast[ChatConstants.userImage] = user?.userImageUrl.handleNull()
            secondUserLast[ChatConstants.isSeen] = false
            secondUserLast[ChatConstants.messageType] = messageType
            secondUserLast[ChatConstants.unSeen] = ServerValue.increment(1)

            firestore.getReference("${ChatConstants.lastMessagesNode}/${userId}/${currentUserId}")
                .updateChildren(secondUserLast)

            emit(UiState.Success(downloadUrl))
        } catch (e: Exception) {
            e.printStackTrace()
            emit(UiState.Failure(e.message ?: "Failed to upload image"))
        }
    }

    override suspend fun getCustomerServiceChats(): Flow<UiState<List<LastMessageModel>>> =
        callbackFlow {
            val currentUserId = sharedPreferenceManager.getCurrentUser()?.id?.handleNull()
            if (currentUserId == null) {
                trySend(UiState.Success(emptyList()))
                awaitClose {}
                return@callbackFlow
            }
            
            val adminId = ChatConstants.ADMIN_ID
            val baseLink = firestore.getReference("${ChatConstants.lastMessagesNode}/$currentUserId/$adminId")
            
            val listener = object : ValueEventListener {
                override fun onDataChange(snapshot: DataSnapshot) {
                    CoroutineScope(Dispatchers.IO).launch {
                        try {
                            val chatList = mutableListOf<LastMessageModel>()
                            snapshot.getValue(LastMessageModel::class.java)?.let { lastMessage ->
                                lastMessage.nodeKey = snapshot.key ?: adminId
                                chatList.add(lastMessage)
                            }
                            trySend(UiState.Success(chatList))
                        } catch (e: Exception) {
                            e.printStackTrace()
                            trySend(UiState.Failure("Failed to parse customer service chats"))
                        }
                    }
                }

                override fun onCancelled(error: DatabaseError) {
                    println("Firebase error: ${error.message}")
                    trySend(UiState.Failure(error.message ?: "Failed to load customer service chats"))
                }
            }
            val registration = baseLink.addValueEventListener(listener)
            awaitClose {
                baseLink.removeEventListener(listener)
            }
        }
}
