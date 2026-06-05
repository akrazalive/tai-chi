const crypto = require('crypto');
const pool = require('../db');

const User = {};

/**
 * Authenticate user by Laravel Sanctum token
 * @param {string} token - The Format: "id|plainTextToken"
 * @returns {Promise<Object|null>} - User object or null
 */
User.getUserByToken = async (token) => {
    if (!token || !token.includes('|')) return null;

    const [id, plainTextToken] = token.split('|');
    
    // Hash the plain token using SHA-256
    const hashedToken = crypto.createHash('sha256').update(plainTextToken).digest('hex');

    try {
        // Find the valid token in personal_access_tokens
        const tokenQuery = `
            SELECT tokenable_id 
            FROM personal_access_tokens 
            WHERE id = $1 
            AND token = $2
            limit 1
        `;
        // Note: Sanctum doesn't expire tokens by default unless configured, 
        // but if we had 'expires_at' we should check it: AND (expires_at IS NULL OR expires_at > NOW())
        
        const tokenResult = await pool.query(tokenQuery, [id, hashedToken]);

        if (tokenResult.rows.length > 0) {
            const userId = tokenResult.rows[0].tokenable_id;

            // Fetch user details
            const userQuery = 'SELECT id, name, email FROM users WHERE id = $1';
            const userResult = await pool.query(userQuery, [userId]);

            if (userResult.rows.length > 0) {
                return userResult.rows[0];
            }
        }
    } catch (err) {
        console.error('Error verifying token:', err);
    }

    return null;
};

module.exports = User;
