<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GOF Patterns</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        h1 { color: #333; margin-bottom: 30px; text-align: center; }
        .category { margin-bottom: 40px; }
        .category h2 { color: #2c3e50; margin-bottom: 15px; border-left: 4px solid #3498db; padding-left: 15px; }
        .patterns-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .pattern-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: transform 0.2s; cursor: pointer; }
        .pattern-card:hover { transform: translateY(-5px); box-shadow: 0 4px 8px rgba(0,0,0,0.15); }
        .pattern-card h3 { color: #2c3e50; margin-bottom: 10px; }
        .pattern-card a { text-decoration: none; color: #3498db; font-weight: 500; }
    </style>
</head>
<body>
<div class="container">
    <h1>GOF Patterns</h1>

    <?php foreach ($patterns as $category => $patternList): ?>
        <div class="category">
            <h2><?= $category ?> Patterns</h2>
            <div class="patterns-grid">
                <?php foreach ($patternList as $pattern): ?>
                    <div class="pattern-card">
                        <h3><?= $pattern ?></h3>
                        <a href="/pattern/<?= $category ?>/<?= $pattern ?>">View Details →</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>
