const { Pool } = require('pg');
const path = require('path');
const dotenv = require('dotenv');

// Load environment variables from the root Laravel .env file
dotenv.config({ path: path.resolve(__dirname, '../../.env') });

// Parse DB_HOST if it's not an IP address (though pg usually handles this, sometimes needed for docker/local setups)
const dbHost = process.env.DB_HOST || '127.0.0.1';

const pool = new Pool({
  user: process.env.DB_USERNAME,
  host: dbHost,
  database: process.env.DB_DATABASE,
  password: process.env.DB_PASSWORD,
  port: process.env.DB_PORT || 5432,
  max: 1000, // Max number of clients in the pool
  idleTimeoutMillis: 30000, // Close idle clients after 30 seconds
  connectionTimeoutMillis: 2000, // Return an error after 2 seconds if connection could not be established
});

pool.on('error', (err) => {
  console.error('Unexpected error on idle client', err);
  process.exit(-1);
});

module.exports = pool;
