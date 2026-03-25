<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Completion Certificate - Mithun V</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Great+Vibes&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Roboto:wght@300;400&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold-primary: #D4AF37;
            --gold-dark: #B8860B;
            --border-color: #2c3e50;
            --text-color: #1a1a1a;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
            font-family: 'Roboto', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Portrait Orientation */
        .certificate-container {
            width: 210mm;
            height: 297mm;
            padding: 15mm;
            background-color: #fff;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            position: relative;
            box-sizing: border-box;
            background-image: radial-gradient(circle, #fff 0%, #f9f9f9 100%);
            overflow: hidden; /* Prevent watermark overflow */
        }

        /* Watermark */
        .certificate-container::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 500px;
            height: 500px;
            background-image: url('images/vbm_logo.png');
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            transform: translate(-50%, -50%);
            opacity: 0.04; /* Very light watermark */
            z-index: 0;
            pointer-events: none;
            filter: grayscale(100%); /* Optional: reduce saturation */
        }

        /* Ornate Border */
        .outer-border {
            border: 5px double var(--border-color);
            height: 100%;
            width: 100%;
            box-sizing: border-box;
            padding: 5px;
            position: relative;
            z-index: 1; /* Ensure content is above watermark if needed, though opacity is low */
        }

        .inner-border {
            border: 2px solid var(--gold-primary);
            height: 100%;
            width: 100%;
            box-sizing: border-box;
            padding: 20px; /* Reduced from 25px */
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
        }

        /* Decorative Corners */
        .inner-border::before, .inner-border::after,
        .outer-border::before, .outer-border::after {
            content: '';
            position: absolute;
            width: 40px;
            height: 40px;
            border: 3px solid var(--gold-dark);
            z-index: 10;
        }

        .outer-border::before { top: -10px; left: -10px; border-right: none; border-bottom: none; }
        .outer-border::after { top: -10px; right: -10px; border-left: none; border-bottom: none; }
        .inner-border::before { bottom: -10px; left: -10px; border-right: none; border-top: none; }
        .inner-border::after { bottom: -10px; right: -10px; border-left: none; border-top: none; }

        /* Header Section */
        .header {
            text-align: center;
            width: 100%;
        }

        .logo {
            max-width: 110px; /* Slightly reduced */
            margin-bottom: 5px; /* Reduced */
        }

        .address-box {
            font-size: 13px;
            color: #444;
            margin-bottom: 15px;
            line-height: 1.3;
            font-style: italic;
        }

        .certificate-title {
            font-family: 'Cinzel', serif;
            font-size: 30px; /* Slightly reduced to ensure one line */
            color: var(--border-color);
            margin:0px;
            letter-spacing: 2px;
            text-transform: uppercase;
            white-space: nowrap; /* Force one line */
        }

        .sub-title {
            font-family: 'Playfair Display', serif;
            font-size: 18px; /* Slightly reduced */
            font-style: italic;
            margin-top: 0px;
            color: #555;
        }

        /* Content Section */
        .content {
            text-align: center;
            width: 90%;
            margin: 0; /* Removed margin to bring name closer */
        }

        .intro-text {
            font-size: 14px;
            line-height: 1.5;
            color: #444;
            text-align: center;
            margin: 10px 0;
        }

        .recipient-name {
            font-family: 'Times New Roman', Times, serif;
            font-size: 52px; /* Increased back slightly for prominence */
            color: black;
            margin: 0px; /* Heavily reduced to bring name closer */
            font-weight: normal;
        }

        .project-title {
            font-family: 'Playfair Display', serif;
            font-weight: bold;
            font-size: 18px;
            color: var(--border-color);
            margin: 10px 0;
            border-bottom: 1px solid #ddd;
            display: inline-block;
            padding-bottom: 3px;
        }

        .project-description {
            font-size: 14px;
            line-height: 1.5;
            color: #444;
            text-align: justify;
            margin: 10px 0;
        }

        .period {
            font-weight: bold;
            color: #333;
        }

        /* Footer Section */
        .footer {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            margin-top: 5px;
            padding-bottom: 10px;
        }

        .signature-row {
            display: flex;
            justify-content: space-between;
            width: 100%;
            margin-top: 15px; /* Reduced */
        }

        .signature-block {
            text-align: center;
            width: 180px;
        }

        .signature-line {
            border-top: 1.5px solid var(--border-color);
            margin-bottom: 5px;
        }

        .signature-text {
            font-size: 12px;
            color: #3f3d3dff;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Print Settings */
        @media print {
            body { background: none; }
            .certificate-container {
                box-shadow: none;
                margin: 0;
                width: 100%;
                height: 100%;
            }
            .certificate-container::before {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                opacity: 0.05;
            }
            @page {
                size: portrait;
                margin: 0;
            }
            .no-print { display: none; }
        }

        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 24px;
            background: var(--border-color);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            z-index: 100;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">Print Certificate</button>

    <div class="certificate-container">
        <div class="outer-border">
            <div class="inner-border">
                
                <div class="header">
                    <img src="images/vbm_logo.png" alt="VBM Rasi Crackers Logo" class="logo">
                    <div class="address-box">
                        <strong>VBM RASI CRACKERS</strong><br>
                        Karupusamy Temple Near,South Street, Vadakampatti,<br>
                        Madurai - 625019
                    </div>
                    <h1 class="certificate-title">Project Completion Certificate</h1>
                    <div class="sub-title">This is to certify that</div>
                </div>

                <div class="content">
                    <div class="recipient-name">Mithun V</div>
                    <div class="intro-text">
                        (Register No: <strong>24MCA509</strong>), pursuing Master of Computer Applications at <br>
                        <strong>Arul Anandar College, Karumathur</strong>,<br><br>has successfully completed a project titled
                    </div>
                    
                    <div class="project-title">“VBM RASI CRACKERS ONLINE SALES PORTAL”</div>
                    
                    <div class="intro-text">
                               at VBM Rasi Crackers during the period from <strong>23.12.2025</strong> to <strong>22.01.2026</strong>.
                    </div>

                    <div class="project-description">
                        During this period, he was involved in the design and development of an online sales portal for the company. The project includes product management, user registration and login system, shopping cart functionality, order processing, and payment integration. He also worked on database management and admin panel features for efficient product and order handling.
                    </div>

                    <div class="intro-text">
                        He has shown good technical knowledge, dedication, and sincere efforts in completing the project within the specified duration. His performance during the project period was found to be satisfactory.
                    </div>
                </div>

                <div class="footer">
                    <div style="font-style: italic; color: #777; font-size: 13px; text-align: center; margin-bottom: 10px;">
                        "We wish him all the best for his future endeavors."
                    </div>

                    <div class="signature-row">
                        <div class="signature-block">
                            <div class="signature-line"></div>
                            <div class="signature-text">Authorized Signatory</div>
                            <div style="font-size: 11px; color: #888;">VBM Rasi Crackers</div>
                        </div>

                        <div class="signature-block">
                            <div class="signature-line"></div>
                            <div class="signature-text">Date of Issue</div>
                            
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
