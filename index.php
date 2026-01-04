<?php
// index.php — Converter Web Tools (Home Page)

// Optional: include header if you already use one
// include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Converter Web Tools – Hashing, Encoding & Online Utilities</title>

    <meta name="description" content="Free online converter web tools for hashing, encoding, decoding, encryption, formatting and QR codes. Includes MD5, SHA-256, Base64, JSON, XML and more.">
    <meta name="keywords" content="converter web tools, hash generator, md5, sha256, sha512, base64, json formatter, xml formatter, qr code generator">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8f9fb;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 40px 20px;
        }

        h1 {
            font-size: 2.4rem;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 30px;
        }

        .tools-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
        }

        .tool-card {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .tool-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .tool-card h3 {
            margin-top: 0;
            font-size: 1.2rem;
        }

        .tool-card p {
            font-size: 0.95rem;
            color: #555;
        }

        footer {
            text-align: center;
            padding: 30px 15px;
            font-size: 0.9rem;
            color: #777;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Converter Web Tools</h1>
    <p class="subtitle">
        Powerful online utilities for hashing, encoding, decoding, encryption, formatting, and generation tasks — all in one place.
    </p>

    <div class="tools-grid">

        <div class="tool-card">
            <h3>Hash Generators</h3>
            <p>
                Generate secure hashes using MD5, SHA-1, SHA-256, SHA-512, SHA-3 and Keccak algorithms.
            </p>
        </div>

        <div class="tool-card">
            <h3>Encoding & Decoding</h3>
            <p>
                Encode or decode data using Base64, Base32, URL encoding and other popular formats.
            </p>
        </div>

        <div class="tool-card">
            <h3>Encryption & Decryption</h3>
            <p>
                Encrypt and decrypt text securely using common cryptographic techniques for learning and testing.
            </p>
        </div>

        <div class="tool-card">
            <h3>JSON & XML Tools</h3>
            <p>
                Format, validate, minify and beautify JSON and XML data instantly.
            </p>
        </div>

        <div class="tool-card">
            <h3>QR Code Tools</h3>
            <p>
                Generate QR codes for URLs, text, contact details and more with instant preview.
            </p>
        </div>

        <div class="tool-card">
            <h3>Text & Data Utilities</h3>
            <p>
                Case converters, text formatters, string generators and other useful productivity tools.
            </p>
        </div>

    </div>
</div>

<footer>
    © <?php echo date('Y'); ?> Converter Web Tools — Free Online Utilities
</footer>

</body>
</html>

<?php
// Optional: include footer
// include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php';
?>
