const pool = require('../db');

const Course = {};

/**
 * Update the last watched time for a course enrollment by ID
 * @param {number} enrollId - The ID of the course_enrolls record
 * @param {string} time - The time
 */
Course.updateLastWatchedTime = async (enrollId, time) => {
    try {
        const query = `
            UPDATE course_enrolls 
            SET last_watched_time = $2, updated_at = NOW() 
            WHERE id = $1
        `;
        await pool.query(query, [enrollId, time]);
        return true;
    } catch (err) {
        console.error('Error updating last watched time:', err);
        throw err;
    }
};

module.exports = Course;
