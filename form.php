<!DOCTYPE html>
<html>
<head>
    <title>Week 11 Activity</title>
</head>

<body>

<div class="box">

    <h2>Security Lab Activity</h2>
    <p>Test form security protection</p>

    <form method="post" action="/submit">
        <?= csrf_field() ?>

        <input type="text" name="username" placeholder="Enter username">
        <button type="submit">Submit</button>
    </form>

    <?php if(isset($username)): ?>
        <div class="output">
            <h3>Output:</h3>
            <p><?= esc($username) ?></p>
        </div>
    <?php endif; ?>

    <style>
    * {
        box-sizing: border-box;
    }

    body {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f4f6f8;
    }

    .box {
        background: white;
        padding: 30px;
        border-radius: 12px;
        width: 350px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        text-align: center;
    }

    input, button {
        width: 100%;
        padding: 10px;
        margin-top: 10px;
        border-radius: 6px;
    }

    input {
        border: 1px solid #ccc;
    }

    button {
        background: #4CAF50;
        color: white;
        border: none;
        cursor: pointer;
    }

    button:hover {
        background: #45a049;
    }

    .output {
        margin-top: 15px;
    }
</style>

</div>

</body>
</html>