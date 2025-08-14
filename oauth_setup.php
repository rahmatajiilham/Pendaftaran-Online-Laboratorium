<?php
/**
 * OAuth Setup Guide
 * Panduan setup Google dan Facebook OAuth
 */

echo "<h1>🔐 OAuth Setup Guide</h1>";
echo "<p>Panduan lengkap untuk mengaktifkan login Google dan Facebook</p>";

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OAuth Setup Guide</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
        .container { max-width: 1000px; margin: 0 auto; }
        .step { background: #f8f9fa; padding: 20px; margin: 20px 0; border-radius: 8px; border-left: 4px solid #007bff; }
        .warning { background: #fff3cd; border-left-color: #ffc107; }
        .success { background: #d4edda; border-left-color: #28a745; }
        .error { background: #f8d7da; border-left-color: #dc3545; }
        code { background: #e9ecef; padding: 2px 5px; border-radius: 3px; font-family: monospace; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto; }
        .btn { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 5px; }
        .btn:hover { background: #0056b3; }
        .btn-success { background: #28a745; }
        .btn-success:hover { background: #1e7e34; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-warning:hover { background: #e0a800; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { padding: 10px; text-align: left; border: 1px solid #dee2e6; }
        th { background: #f8f9fa; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="step success">
            <h2>✅ Status OAuth Integration</h2>
            <p><strong>Google OAuth:</strong> 
                <?php if (defined('GOOGLE_CLIENT_ID') && GOOGLE_CLIENT_ID !== 'your-google-client-id.apps.googleusercontent.com'): ?>
                    <span style="color: #28a745;">✅ Configured</span>
                <?php else: ?>
                    <span style="color: #dc3545;">❌ Not Configured</span>
                <?php endif; ?>
            </p>
            <p><strong>Facebook OAuth:</strong> 
                <?php if (defined('FACEBOOK_APP_ID') && FACEBOOK_APP_ID !== 'your-facebook-app-id'): ?>
                    <span style="color: #28a745;">✅ Configured</span>
                <?php else: ?>
                    <span style="color: #dc3545;">❌ Not Configured</span>
                <?php endif; ?>
            </p>
        </div>

        <div class="step">
            <h2>🚀 Quick Start</h2>
            <ol>
                <li><a href="create_oauth_table.php" class="btn btn-success">1. Create OAuth Table</a></li>
                <li><a href="#google-setup" class="btn">2. Setup Google OAuth</a></li>
                <li><a href="#facebook-setup" class="btn">3. Setup Facebook OAuth</a></li>
                <li><a href="auth_login.php" class="btn btn-warning">4. Test OAuth Login</a></li>
            </ol>
        </div>

        <div class="step" id="google-setup">
            <h2>🔵 Google OAuth Setup</h2>
            
            <h3>Step 1: Create Google Cloud Project</h3>
            <ol>
                <li>Go to <a href="https://console.cloud.google.com/" target="_blank">Google Cloud Console</a></li>
                <li>Create a new project or select existing project</li>
                <li>Enable Google+ API and Google OAuth2 API</li>
            </ol>
            
            <h3>Step 2: Create OAuth 2.0 Credentials</h3>
            <ol>
                <li>Go to <strong>APIs & Services > Credentials</strong></li>
                <li>Click <strong>Create Credentials > OAuth 2.0 Client IDs</strong></li>
                <li>Choose <strong>Web application</strong></li>
                <li>Add authorized redirect URIs:</li>
            </ol>
            
            <pre><code>http://localhost/PERMINTAAN%20PEMERIKSAAN%20PENDAFTARAN%20ONLINE%20LABORATORIUM/google_callback.php
https://yourdomain.com/google_callback.php</code></pre>
            
            <h3>Step 3: Update Configuration</h3>
            <p>Edit <code>config/oauth.php</code> and replace:</p>
            <pre><code>define('GOOGLE_CLIENT_ID', 'your-actual-client-id.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', 'your-actual-client-secret');</code></pre>
        </div>

        <div class="step" id="facebook-setup">
            <h2>🔵 Facebook OAuth Setup</h2>
            
            <h3>Step 1: Create Facebook App</h3>
            <ol>
                <li>Go to <a href="https://developers.facebook.com/" target="_blank">Facebook Developers</a></li>
                <li>Click <strong>My Apps > Create App</strong></li>
                <li>Choose <strong>Consumer</strong> app type</li>
                <li>Fill in app details</li>
            </ol>
            
            <h3>Step 2: Setup Facebook Login</h3>
            <ol>
                <li>In your app dashboard, click <strong>Add Product</strong></li>
                <li>Find <strong>Facebook Login</strong> and click <strong>Set Up</strong></li>
                <li>Choose <strong>Web</strong> platform</li>
                <li>Add your site URL:</li>
            </ol>
            
            <pre><code>http://localhost/PERMINTAAN%20PEMERIKSAAN%20PENDAFTARAN%20ONLINE%20LABORATORIUM/
https://yourdomain.com/</code></pre>
            
            <h3>Step 3: Configure Valid OAuth Redirect URIs</h3>
            <p>In Facebook Login settings, add:</p>
            <pre><code>http://localhost/PERMINTAAN%20PEMERIKSAAN%20PENDAFTARAN%20ONLINE%20LABORATORIUM/facebook_callback.php
https://yourdomain.com/facebook_callback.php</code></pre>
            
            <h3>Step 4: Update Configuration</h3>
            <p>Edit <code>config/oauth.php</code> and replace:</p>
            <pre><code>define('FACEBOOK_APP_ID', 'your-actual-app-id');
define('FACEBOOK_APP_SECRET', 'your-actual-app-secret');</code></pre>
        </div>

        <div class="step warning">
            <h2>⚠️ Important Notes</h2>
            <ul>
                <li><strong>HTTPS Required:</strong> For production, OAuth requires HTTPS</li>
                <li><strong>Domain Verification:</strong> Verify your domain in both Google and Facebook</li>
                <li><strong>Privacy Policy:</strong> Both platforms require privacy policy URL</li>
                <li><strong>App Review:</strong> Facebook may require app review for certain permissions</li>
                <li><strong>Rate Limits:</strong> Be aware of API rate limits</li>
            </ul>
        </div>

        <div class="step">
            <h2>🧪 Testing OAuth</h2>
            
            <h3>Test URLs:</h3>
            <table>
                <tr>
                    <th>Component</th>
                    <th>URL</th>
                    <th>Status</th>
                </tr>
                <tr>
                    <td>Login Page</td>
                    <td><a href="auth_login.php">auth_login.php</a></td>
                    <td>✅ Ready</td>
                </tr>
                <tr>
                    <td>Google OAuth</td>
                    <td><a href="google_oauth.php">google_oauth.php</a></td>
                    <td><?php echo (defined('GOOGLE_CLIENT_ID') && GOOGLE_CLIENT_ID !== 'your-google-client-id.apps.googleusercontent.com') ? '✅ Ready' : '❌ Need Config'; ?></td>
                </tr>
                <tr>
                    <td>Facebook OAuth</td>
                    <td><a href="facebook_oauth.php">facebook_oauth.php</a></td>
                    <td><?php echo (defined('FACEBOOK_APP_ID') && FACEBOOK_APP_ID !== 'your-facebook-app-id') ? '✅ Ready' : '❌ Need Config'; ?></td>
                </tr>
                <tr>
                    <td>User Dashboard</td>
                    <td><a href="user_dashboard.php">user_dashboard.php</a></td>
                    <td>✅ Ready</td>
                </tr>
            </table>
        </div>

        <div class="step">
            <h2>🔧 Troubleshooting</h2>
            
            <h3>Common Issues:</h3>
            <ul>
                <li><strong>redirect_uri_mismatch:</strong> Check redirect URIs in OAuth settings</li>
                <li><strong>invalid_client:</strong> Verify Client ID and Secret</li>
                <li><strong>access_denied:</strong> User cancelled or app not approved</li>
                <li><strong>invalid_grant:</strong> Authorization code expired or already used</li>
            </ul>
            
            <h3>Debug Steps:</h3>
            <ol>
                <li>Check PHP error logs</li>
                <li>Verify OAuth credentials</li>
                <li>Test redirect URIs</li>
                <li>Check database table exists</li>
                <li>Verify CURL is enabled</li>
            </ol>
        </div>

        <div class="step success">
            <h2>🎉 Next Steps</h2>
            <p>After configuring OAuth credentials:</p>
            <ol>
                <li><a href="create_oauth_table.php" class="btn btn-success">Create Database Table</a></li>
                <li><a href="auth_login.php" class="btn">Test Login Page</a></li>
                <li><a href="user_dashboard.php" class="btn">Check User Dashboard</a></li>
                <li><a href="dashboard.php" class="btn btn-warning">Admin Dashboard</a></li>
            </ol>
        </div>

    </div>
</body>
</html>
