<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to LensLab</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
        }
        .content {
            padding: 30px;
            color: #333;
        }
        .user-info {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .user-info h3 {
            margin-top: 0;
            color: #667eea;
        }
        .info-row {
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            width: 150px;
        }
        .value {
            color: #333;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            font-weight: bold;
        }

        .button-link {
            display: inline-block;
            padding: 12px 30px;
            background: #2563EB;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            font-weight: bold;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #777;
            font-size: 14px;
        }
        .features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 20px 0;
        }
        .feature-box {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }
        .feature-icon {
            font-size: 30px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>🎉 Welcome to LensLab!</h1>
            <p>Your account has been successfully created</p>
        </div>

        <!-- Content -->
        <div class="content">
            <p>Hi <strong>{{ $user->name }}</strong>,</p>
            
            <p>Thank you for registering at <strong>LensLab</strong> - Your trusted partner for camera and photography equipment rental!</p>

            <!-- User Information -->
            <div class="user-info">
                <h3>📋 Your Account Information</h3>
                <div class="info-row">
                    <span class="label">Full Name:</span>
                    <span class="value">{{ $user->name }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Email Address:</span>
                    <span class="value">{{ $user->email }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Account Role:</span>
                    <span class="value">{{ ucfirst($user->role) }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Registration Date:</span>
                    <span class="value">{{ $user->created_at->format('d F Y, H:i') }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Account Status:</span>
                    <span class="value">
                        @if($user->email_verified_at)
                            ✅ Verified
                        @else
                            ⏳ Pending Verification
                        @endif
                    </span>
                </div>
            </div>

            <!-- Features -->
            <h3>🚀 What You Can Do at LensLab:</h3>
            <div class="features">
                <div class="feature-box">
                    <div class="feature-icon">📷</div>
                    <strong>Browse Catalog</strong>
                    <p style="font-size: 12px; margin: 5px 0 0 0;">Explore various cameras and equipment</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">🔍</div>
                    <strong>Search & Filter</strong>
                    <p style="font-size: 12px; margin: 5px 0 0 0;">Find items quickly by category</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">💰</div>
                    <strong>Competitive Prices</strong>
                    <p style="font-size: 12px; margin: 5px 0 0 0;">Best rental rates guaranteed</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">🛡️</div>
                    <strong>Secure Platform</strong>
                    <p style="font-size: 12px; margin: 5px 0 0 0;">Your data is safe with us</p>
                </div>
            </div>

            <!-- Call to Action -->
            <div style="text-align: center; margin-top: 30px;">
                <p><strong>Ready to explore?</strong></p>
                <a href="{{ url('/catalog') }}" class="button-link">
                    Browse Our Catalog
                </a>
            </div>

            <!-- Additional Info -->
            <div style="margin-top: 30px; padding: 15px; background-color: #fff3cd; border-left: 4px solid #ffc107; border-radius: 4px;">
                <strong>💡 Tips:</strong>
                <ul style="margin: 10px 0 0 20px; padding: 0;">
                    <li>Complete your profile for a better experience</li>
                    <li>Check our catalog regularly for new items</li>
                    <li>Contact us if you need assistance</li>
                </ul>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>LensLab</strong> - Professional Camera Rental Service</p>
            <p>📧 Email: lenslab2112@gmail.com | 🌐 Website: {{ url('/') }}</p>
            <p style="font-size: 12px; color: #999;">
                This email was sent because you registered at LensLab.<br>
                If you did not register, please ignore this email.
            </p>
        </div>
    </div>
</body>
</html>