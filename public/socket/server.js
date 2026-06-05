const express = require('express');
const http = require('http');
const { Server } = require('socket.io');
const pool = require('./db');
require('dotenv').config();

const UserModel = require('./models/user.model');
const CourseModel = require('./models/course.model');

const app = express();
const server = http.createServer(app);

// Socket.IO server with CORS configuration and optimization settings
const io = new Server(server, {
  cors: {
    origin: '*',
    methods: ['GET', 'POST'],
  },
  pingTimeout: 60000, // How many ms without a pong packet to consider the connection closed (60s)
  pingInterval: 25000, // How many ms before sending a new ping packet (25s)
  connectTimeout: 45000, // Connection timeout
  transports: ['websocket', 'polling'], // Allow both transports, prefer websocket
});

// Middleware
app.use(express.json());

// Basic health check endpoint
app.get('/health', (req, res) => {
  res.json({ 
    status: 'OK', 
    message: 'Sensys Socket Server is running',
    timestamp: new Date().toISOString()
  });
});

// Socket.IO connection handler
io.on('connection', (socket) => {
  console.log(`✓ User connected: ${socket.id}`);

  /**
   * Authenticate user with token
   * Payload: { token: "id|plainTextToken" }
   */
  socket.on('authenticate', async (data) => {
    try {
      const { token } = data;

      if (!token) {
        return socket.emit('auth_response', {
          status: 0,
          message: 'Token is required'
        });
      }

      const user = await UserModel.getUserByToken(token);

      if (!user) {
        return socket.emit('auth_response', {
          status: 0,
          message: 'Invalid token'
        });
      }

      // Store user data in socket
      socket.userData = user;

      socket.emit('auth_response', {
        status: 1,
        message: 'Authentication successful',
        user: {
          id: String(user.id),
          name: user.name,
          email: user.email
        }
      });
      console.log(`✓ User authenticated: ${user.name} (${user.id})`);

    } catch (err) {
      console.error('Authentication error:', err.message);
      socket.emit('auth_response', {
        status: 0,
        message: 'Authentication failed'
      });
    }
  });

  /**
   * Update video progress
   * Payload: { enroll_id: 1, time: "00:10:25" }
   */
  socket.on('update_video_progress', async (data) => {
    try {
        const { enroll_id, time } = data;

        if (!enroll_id || !time) {
            return socket.emit('error', { message: 'Missing enroll_id or time' });
        }

        await CourseModel.updateLastWatchedTime(enroll_id, time);
        
        socket.emit('video_progress_updated', { 
            success: true, 
            enroll_id: enroll_id, 
            time: time 
        });
        
    } catch (err) {
        console.error('Video progress update error:', err.message);
        socket.emit('error', { message: 'Failed to update video progress' });
    }
  });

  /**
   * Disconnect handler
   */
  socket.on('disconnect', () => {
    console.log(`✗ User disconnected: ${socket.id}`);
  });

  /**
   * Error handler
   */
  socket.on('error', (error) => {
    console.error(`Socket error for ${socket.id}:`, error);
  });
});

// Error handling for the server
server.on('error', (error) => {
  console.error('Server error:', error);
});

// Graceful shutdown
const shutdown = () => {
  console.log('Signal received: closing HTTP server');
  server.close(() => {
    console.log('HTTP server closed');
    pool.end();
    process.exit(0);
  });
};

process.on('SIGTERM', shutdown);
process.on('SIGINT', shutdown);

// Start server
const PORT = process.env.SOCKET_PORT || 4005;
const HOST = process.env.SOCKET_HOST || '0.0.0.0';

server.listen(PORT, HOST, () => {
  console.log('═══════════════════════════════════════════');
  console.log('  Sensys Socket.IO Server');
  console.log('═══════════════════════════════════════════');
  console.log(`  ✓ Server running on ${HOST}:${PORT}`);
  console.log(`  ✓ Environment: ${process.env.APP_ENV || 'development'}`);
  console.log('═══════════════════════════════════════════');
  console.log('  Available Events:');
  console.log('    → authenticate');
  console.log('    → update_video_progress');
  console.log('═══════════════════════════════════════════\n');
});
