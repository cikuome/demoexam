<?php
include('db.php');
session_start();
if (!$_SESSION['admin']) die('Чтобы посмотреть панель администратора, надо войти в его аккаунт.');

// Обработка изменения статуса заявки
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];
    $query = $con->query("UPDATE request SET status='$status' WHERE id=$request_id");
    if (!$query) die('update error: ' . $con->error);
}

// Получение всех заявок с данными пользователей
$query = $con->query("SELECT request.*, users.login, users.fullname 
                      FROM request 
                      INNER JOIN users ON request.user_id = users.id");
if (!$query) die('query error: ' . $con->error);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Панель Администратора</title>
    <!-- Google Fonts Roboto -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #FFFFFF;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            font-size: 36px;
            font-weight: 700;
            color: #343A40;
            margin-bottom: 10px;
        }

        .container > p {
            text-align: center;
            font-size: 16px;
            font-weight: 400;
            color: #343A40;
            margin-bottom: 30px;
        }

        .request-card {
            background-color: #f9f9f9;
            border: 1px solid #CED4DA;
            border-radius: 6px;
            padding: 20px;
            margin-bottom: 25px;
            transition: box-shadow 0.2s;
        }

        .request-card:hover {
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .request-card h2 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 24px;
            font-weight: 500;
            color: #343A40;
        }

        .request-card b {
            display: inline-block;
            width: 150px;
            font-weight: 500;
            color: #343A40;
            margin-bottom: 5px;
        }

        .request-card br {
            margin-bottom: 5px;
        }

        form label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #343A40;
        }

        form select,
        form button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #CED4DA;
            border-radius: 4px;
            font-family: 'Roboto', sans-serif;
            font-size: 16px;
            background-color: #FFFFFF;
            transition: all 0.2s;
        }

        form select:focus {
            outline: none;
            border-color: #28A745;
            box-shadow: 0 0 0 2px rgba(40,167,69,0.2);
        }

        form button {
            background-color: #28A745;
            color: white;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }

        form button:hover {
            background-color: #218838;
        }

        hr {
            margin: 20px 0;
            border: 0;
            border-top: 1px dashed #CED4DA;
        }

        /* Адаптив для мобильных 390px */
        @media (max-width: 390px) {
            body {
                padding: 15px;
            }
            .container {
                padding: 15px;
            }
            h1 {
                font-size: 28px;
            }
            .request-card b {
                width: 120px;
                font-size: 14px;
            }
            .request-card h2 {
                font-size: 20px;
            }
            form select,
            form button {
                padding: 8px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Панель администратора</h1>
        <p>Управление заявками пользователей</p>

        <?php
        $i = 0;
        while ($request = $query->fetch_assoc()) {
            $i++;
        ?>
            <div class="request-card">
                <h2>Заявка №<?= $i ?> от <?= htmlspecialchars($request['login']) ?></h2>
                <b>ФИО:</b> <?= htmlspecialchars($request['fullname']) ?><br>
                <b>Дата:</b> <?= htmlspecialchars($request['date']) ?><br>
                <b>Вид услуги:</b> <?= htmlspecialchars($request['curses']) ?><br>
                <b>Тип оплаты:</b> <?= htmlspecialchars($request['payment']) ?><br>
                <b>Статус:</b>
                <form action="" method="POST">
                    <input type="hidden" name="request_id" value="<?= $request['id'] ?>">
                    <select name="status">
                        <option <?= $request['status'] == 'Новая' ? 'selected' : '' ?> value="Новая">Новая</option>
                        <option <?= $request['status'] == 'Мероприятие назначено' ? 'selected' : '' ?> value="Мероприятие назначено">Мероприятие назначено</option>
                        <option <?= $request['status'] == 'Мероприятие завершено' ? 'selected' : '' ?> value="Мероприятие завершено">Мероприятие завершено</option>
                    </select>
                    <button type="submit">Сохранить</button>
                </form>
                <hr>
            </div>
        <?php } ?>
    </div>
</body>
</html>