<?php
/**
 * Certificate Generation Page
 * DUMBLEDORE TEQ Training Institute
 * 
 * Generates and displays professional certificates for students
 * with certificate number and course completion details
 */

require_once 'config.php';

// Get certificate number from URL
$certificate_number = sanitize_input($_GET['cert'] ?? '');

if (empty($certificate_number)) {
    die('
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Certificate - DUMBLEDORE TEQ</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body {
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    min-height: 100vh;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                }
                .error-box {
                    background: white;
                    padding: 40px;
                    border-radius: 10px;
                    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
                    text-align: center;
                }
            </style>
        </head>
        <body>
            <div class="error-box">
                <h2 class="text-danger">Certificate Not Found</h2>
                <p class="mt-3">Please provide a valid certificate number.</p>
                <a href="/" class="btn btn-primary mt-3">Go Back to Home</a>
            </div>
        </body>
        </html>
    ');
}

// Fetch certificate data from database
try {
    $cert_sql = "SELECT * FROM student_registrations WHERE certificate_number = ?";
    $stmt = $conn->prepare($cert_sql);
    
    if (!$stmt) {
        throw new Exception('Database error');
    }
    
    $stmt->bind_param('s', $certificate_number);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        die('
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Certificate - DUMBLEDORE TEQ</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                <style>
                    body {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        min-height: 100vh;
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    }
                    .error-box {
                        background: white;
                        padding: 40px;
                        border-radius: 10px;
                        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
                        text-align: center;
                    }
                </style>
            </head>
            <body>
                <div class="error-box">
                    <h2 class="text-danger">Certificate Not Found</h2>
                    <p class="mt-3">Certificate number: ' . htmlspecialchars($certificate_number) . '</p>
                    <a href="/" class="btn btn-primary mt-3">Go Back to Home</a>
                </div>
            </body>
            </html>
        ');
    }
    
    $certificate = $result->fetch_assoc();
    $stmt->close();
    
    // Format dates
    $completion_date = !empty($certificate['completion_date']) 
        ? date('l, F j, Y', strtotime($certificate['completion_date']))
        : date('l, F j, Y');
    
    $registration_date = date('F j, Y', strtotime($certificate['registration_date']));
    
} catch (Exception $e) {
    error_log('Certificate Error: ' . $e->getMessage());
    die('Error retrieving certificate data.');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate - DUMBLEDORE TEQ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a4d 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .certificate-container {
            width: 100%;
            max-width: 900px;
        }
        
        .certificate {
            background: linear-gradient(135deg, #ffffff 0%, #f0f0f5 100%);
            border: 5px solid;
            border-image: linear-gradient(135deg, #00d4ff 0%, #667eea 100%) 1;
            border-radius: 15px;
            padding: 60px;
            box-shadow: 0 20px 60px rgba(0, 212, 255, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .certificate::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(0, 212, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .certificate::after {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -50%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .certificate-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }
        
        .certificate-header {
            margin-bottom: 40px;
        }
        
        .certificate-title {
            font-size: 48px;
            font-weight: 900;
            background: linear-gradient(135deg, #00d4ff 0%, #667eea 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }
        
        .certificate-subtitle {
            font-size: 16px;
            color: #666;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        
        .certificate-body {
            margin: 50px 0;
        }
        
        .certificate-text {
            font-size: 18px;
            color: #333;
            margin-bottom: 30px;
            line-height: 1.8;
        }
        
        .award-text {
            font-size: 20px;
            color: #333;
            margin-bottom: 10px;
        }
        
        .student-name {
            font-size: 36px;
            font-weight: bold;
            color: #00d4ff;
            margin: 20px 0;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        
        .course-name {
            font-size: 24px;
            color: #667eea;
            margin: 30px 0;
            font-weight: 600;
        }
        
        .certificate-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin: 40px 0;
        }
        
        .detail-item {
            text-align: center;
            padding: 20px;
            background: rgba(0, 212, 255, 0.05);
            border-radius: 10px;
            border: 1px solid rgba(0, 212, 255, 0.1);
        }
        
        .detail-label {
            font-size: 12px;
            text-transform: uppercase;
            color: #999;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        
        .detail-value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }
        
        .certificate-footer {
            margin-top: 50px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: end;
        }
        
        .signature-line {
            border-top: 2px solid #333;
            padding-top: 10px;
            margin-top: 30px;
            font-size: 14px;
            color: #666;
            font-weight: 600;
        }
        
        .certificate-footer-text {
            text-align: center;
            font-size: 12px;
            color: #999;
            margin-top: 40px;
            letter-spacing: 0.5px;
        }
        
        .actions {
            margin-top: 40px;
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-action {
            padding: 12px 30px;
            font-size: 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-print {
            background: linear-gradient(135deg, #00d4ff 0%, #667eea 100%);
            color: white;
        }
        
        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 212, 255, 0.3);
        }
        
        .btn-download {
            background: #f0f0f5;
            color: #333;
            border: 2px solid #667eea;
        }
        
        .btn-download:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-home {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .btn-home:hover {
            background: white;
            color: #333;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .certificate {
                box-shadow: none;
                border: 2px solid #00d4ff;
                max-width: 100%;
            }
            
            .actions {
                display: none;
            }
        }
        
        @media (max-width: 768px) {
            .certificate {
                padding: 30px;
            }
            
            .certificate-title {
                font-size: 32px;
            }
            
            .student-name {
                font-size: 24px;
            }
            
            .course-name {
                font-size: 18px;
            }
            
            .certificate-details {
                grid-template-columns: 1fr;
            }
            
            .certificate-footer {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="certificate">
            <div class="certificate-content">
                <div class="certificate-header">
                    <div class="certificate-title">CERTIFICATE OF ACHIEVEMENT</div>
                    <div class="certificate-subtitle">Presented by</div>
                </div>
                
                <div style="font-size: 28px; font-weight: bold; color: #00d4ff; margin: 20px 0; letter-spacing: 3px;">
                    🚀 DUMBLEDORE TEQ 🚀
                </div>
                <div class="certificate-subtitle" style="margin-bottom: 40px; color: #667eea;">
                    Professional Training Institute
                </div>
                
                <div class="certificate-body">
                    <div class="certificate-text">
                        This is proudly presented to
                    </div>
                    
                    <div class="student-name">
                        <?php echo htmlspecialchars($certificate['full_name']); ?>
                    </div>
                    
                    <div class="certificate-text">
                        for successfully completing the
                    </div>
                    
                    <div class="course-name">
                        <?php echo htmlspecialchars($certificate['course_name']); ?>
                    </div>
                    
                    <div class="certificate-text">
                        course with excellent performance and dedication
                    </div>
                </div>
                
                <div class="certificate-details">
                    <div class="detail-item">
                        <div class="detail-label">Certificate Number</div>
                        <div class="detail-value"><?php echo htmlspecialchars($certificate['certificate_number']); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Course Duration</div>
                        <div class="detail-value"><?php echo htmlspecialchars($certificate['course_duration']); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Issue Date</div>
                        <div class="detail-value"><?php echo $registration_date; ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Status</div>
                        <div class="detail-value" style="color: #667eea;">
                            <?php echo ucfirst(htmlspecialchars($certificate['status'])); ?>
                        </div>
                    </div>
                </div>
                
                <div class="certificate-footer">
                    <div>
                        <div style="font-size: 12px; color: #999; margin-bottom: 20px;">
                            Director Signature
                        </div>
                        <div style="font-size: 40px; color: #00d4ff; margin: 10px 0;">
                            ✓
                        </div>
                        <div class="signature-line">
                            Dr. Dumbledore<br>
                            Founder & Director
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: #999; margin-bottom: 20px;">
                            Official Seal
                        </div>
                        <div style="font-size: 40px; color: #667eea; margin: 10px 0;">
                            ⭐
                        </div>
                        <div class="signature-line">
                            DUMBLEDORE TEQ<br>
                            Official Certificate
                        </div>
                    </div>
                </div>
                
                <div class="certificate-footer-text">
                    This certificate is issued on the successful completion of the course. The holder has demonstrated 
                    proficiency in all course objectives and is recognized for their commitment to learning.
                </div>
            </div>
        </div>
        
        <div class="actions">
            <button class="btn-action btn-print" onclick="window.print()">
                🖨️ Print Certificate
            </button>
            <a href="/" class="btn-action btn-home">
                ← Go Back to Home
            </a>
        </div>
    </div>
</body>
</html>
