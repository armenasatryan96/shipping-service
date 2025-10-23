<?php

/**
 * Amazon SP-API Configuration Example
 * 
 * Copy this file to amazon_config.php and fill in your actual credentials
 * 
 * To get these credentials:
 * 1. Create an Amazon Developer account
 * 2. Register your application in Amazon Developer Console
 * 3. Complete OAuth flow to get access_token and refresh_token
 * 4. Get your Seller ID from Amazon Seller Central
 */

return [
    // Amazon Access Token (obtained through OAuth flow)
    'access_token' => 'your_access_token_here',
    
    // Amazon Refresh Token (for token renewal)
    'refresh_token' => 'your_refresh_token_here',
    
    // Amazon App Client ID (from Developer Console)
    'client_id' => 'your_client_id_here',
    
    // Amazon App Client Secret (from Developer Console)
    'client_secret' => 'your_client_secret_here',
    
    // Amazon Seller ID (from Seller Central)
    'seller_id' => 'your_seller_id_here',
    
    // Optional: Amazon Marketplace ID (default: US)
    'marketplace_id' => 'ATVPDKIKX0DER',
];
