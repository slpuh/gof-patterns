<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $patternInfo['name'] ?> Pattern</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 1000px; margin: 0 auto; padding: 20px; }
        .header { background: white; padding: 30px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .header h1 { color: #2c3e50; margin-bottom: 10px; }
        .category-badge { display: inline-block; background: #3498db; color: white; padding: 5px 15px; border-radius: 20px; font-size: 14px; }
        .actions { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .btn { background: #3498db; color: white; border: none; padding: 12px 24px; border-radius: 5px; cursor: pointer; font-size: 16px; margin-right: 10px; }
        .btn:hover { background: #2980b9; }
        .btn-test { background: #27ae60; }
        .btn-test:hover { background: #229954; }
        .output { background: #2c3e50; color: #ecf0f1; padding: 20px; border-radius: 8px; font-family: 'Courier New', monospace; white-space: pre-wrap; margin-top: 20px; display: none; }
        .output.show { display: block; }
        .loading { text-align: center; padding: 20px; color: #7f8c8d; }
        .description { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); line-height: 1.6; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1><?= $patternInfo['name'] ?></h1>
        <span class="category-badge"><?= $patternInfo['category'] ?></span>
    </div>

    <?php if ($patternInfo['description']): ?>
        <div class="description">
            <?= nl2br(htmlspecialchars($patternInfo['description'])) ?>
        </div>
    <?php endif; ?>

    <div class="actions">
        <button class="btn" onclick="runDemo()">▶️ Run Demo</button>
        <button class="btn" onclick="window.location.href='/'">← Back</button>
    </div>

    <div id="output" class="output"></div>
</div>

<script>
    async function runDemo() {
        const output = document.getElementById('output');
        output.classList.add('show');
        output.textContent = 'Running demo...';

        try {
            const response = await fetch('/patterns/<?= $patternInfo['category'] ?>/<?= $patternInfo['name'] ?>', {
                method: 'POST'
            });
            const data = await response.json();

            if (data.success) {
                output.textContent = data.output.join('\n');
            } else {
                output.textContent = 'Error: ' + data.error;
            }
        } catch (error) {
            output.textContent = 'Error: ' + error.message;
        }
    }
</script>
</body>
</html>