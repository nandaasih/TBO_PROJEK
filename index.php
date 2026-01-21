<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phone Validator // Terminal</title>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0d0d0d;
            --container-bg: #1a1a1a;
            --accent-color: #00ff41; /* Green Matrix */
            --error-color: #ff3e3e;
            --text-color: #d1d1d1;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            font-family: 'JetBrains Mono', monospace;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .terminal-window {
            width: 90%;
            max-width: 650px;
            background: var(--container-bg);
            border: 1px solid #333;
            border-radius: 6px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            overflow: hidden;
        }

        .terminal-header {
            background: #333;
            padding: 8px 15px;
            display: flex;
            gap: 8px;
        }

        .dot { height: 12px; width: 12px; border-radius: 50%; display: inline-block; }
        .red { background: #ff5f56; }
        .yellow { background: #ffbd2e; }
        .green { background: #27c93f; }

        .terminal-body {
            padding: 25px;
        }

        h2 { color: var(--accent-color); font-size: 1.2rem; margin-top: 0; }
        .prompt { color: var(--accent-color); }

        input[type="text"] {
            background: transparent;
            border: none;
            border-bottom: 2px solid #333;
            color: var(--accent-color);
            font-family: 'JetBrains Mono', monospace;
            width: 100%;
            padding: 10px 0;
            outline: none;
            font-size: 1rem;
            margin-bottom: 20px;
        }

        input[type="text"]:focus {
            border-bottom-color: var(--accent-color);
        }

        button {
            background: transparent;
            border: 1px solid var(--accent-color);
            color: var(--accent-color);
            padding: 10px 20px;
            cursor: pointer;
            font-family: 'JetBrains Mono', monospace;
            transition: 0.3s;
        }

        button:hover {
            background: var(--accent-color);
            color: #000;
        }

        .output {
            margin-top: 25px;
            padding: 15px;
            border-left: 3px solid var(--accent-color);
            background: rgba(0, 255, 65, 0.05);
            display: none;
        }

        .output.show { display: block; }
        .output.error { border-left-color: var(--error-color); background: rgba(255, 62, 62, 0.05); color: var(--error-color); }

        .cursor {
            display: inline-block;
            width: 10px;
            height: 20px;
            background: var(--accent-color);
            animation: blink 1s infinite;
            vertical-align: middle;
        }

        @keyframes blink { 0%, 100% { opacity: 0; } 50% { opacity: 1; } }
    </style>
</head>
<body>

<div class="terminal-window">
    <div class="terminal-header">
        <span class="dot red"></span>
        <span class="dot yellow"></span>
        <span class="dot green"></span>
        <span style="margin-left: 10px; font-size: 12px; color: #aaa;">root@validator: ~/regex-phone-check</span>
    </div>
    <div class="terminal-body">
        <h2><span class="prompt">>></span> SYSTEM_VALIDATOR_INIT...</h2>
        <p>Gunakan format <span style="color: #888;">+62</span> atau <span style="color: #888;">62</span> (Length: 8-12 digits)</p>
        
        <form method="POST">
            <span class="prompt">user@input:~$</span>
            <input type="text" name="phone" autofocus autocomplete="off" placeholder="masukkan_nomor_telepon" required>
            <button type="submit" name="check">RUN_VALIDATION</button>
        </form>

        <?php if(isset($_POST['check'])): ?>
            <?php
            $phone = $_POST['phone'];
            $pattern = '/^(\+62|62)[0-9]{8,12}$/';
            $isValid = preg_match($pattern, $phone);
            ?>
            
            <div class="output show <?php echo !$isValid ? 'error' : ''; ?>">
                [LOG] Checking string: "<?php echo htmlspecialchars($phone); ?>" <br>
                [LOG] Using Regex: ^(\+62|62)[0-9]{8,12}$ <br>
                [STATUS] <?php echo $isValid ? 'SUCCESS: String matches DFA Final State.' : 'CRITICAL_ERROR: Validation failed.'; ?>
                <br><br>
                <span class="prompt">RESULT:</span> <?php echo $isValid ? 'VALID_INPUT' : 'INVALID_INPUT'; ?>
                <span class="cursor"></span>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>