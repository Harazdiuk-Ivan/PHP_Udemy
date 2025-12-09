<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <?php
    function e($value){
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    $pages = ['recipe1' => 'Recipe 1', 'recipe2' => 'Recipe 2',];
    ?>

    <form method="get" action = 'include.php'>
        <select name='page'>
            <option value=''>Select a recipe</option>
            <?php foreach($pages as $key => $title): ?>
                <option value='<?php echo e($key); ?>' <?php if(!empty($_GET['page']) && $_GET['page'] === $key): ?> selected<?php endif; ?>><?php echo e($title); ?></option>
            <?php endforeach; ?>
        </select>
        <input type="submit" value="Load Recipe">
    </form>


    <?php
    
    if(!empty($_GET['page'])){
        $page = $_GET['page'];
        if(!empty($pages[$page])){
            echo file_get_contents('pages/' . e($_GET['page']) . '.html') ;
        }
    }       
    ?>

</body>
</html>