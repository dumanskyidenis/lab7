<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Генератор жартів</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: sans-serif; text-align: center; padding: 50px; }
        #joke-box { 
            margin-top: 20px; 
            padding: 20px; 
            border: 2px dashed #007bff; 
            font-size: 1.2em;
            display: none; /* Спочатку приховано */
        }
        button { padding: 10px 20px; cursor: pointer; background: #007bff; color: white; border: none; font-size: 16px; }
    </style>
</head>
<body>

    <h1>😂 Випадковий жарт</h1>
    <button id="loadJoke">Отримати жарт</button>
    <div id="joke-box"></div>

    <script>
        $(document).ready(function(){
            $("#loadJoke").click(function(){
                // Використовуємо jQuery для завантаження файлу
                $.get("jokes.txt", function(data){
                    // Розбиваємо текст на масив рядків (по переносу рядка \n)
                    var lines = data.split("\n");
                    // Вибираємо випадковий індекс
                    var randomIndex = Math.floor(Math.random() * lines.length);
                    // Отримуємо випадковий жарт
                    var randomJoke = lines[randomIndex];
                    
                    // Виводимо жарт на сторінку
                    $("#joke-box").text(randomJoke).fadeIn();
                });
            });
        });
    </script>
</body>
</html>