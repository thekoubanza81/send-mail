<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sendmail</title>
        <style>
            body {
                font-family: sans-serif;
                background-color: whitesmoke;
                display: flex;
                /* flex-direction: column; */
                align-items: center;
                justify-content: center;
                /* min-width: 100vw; */
                min-height: 100vh;
            }

            form {
                background-color: white;
                box-shadow: 5px 5px 5px #ddd;
                border: 2px solid #ddd;
                border-radius: 10px;
                padding: 2rem;
                min-width: 300px;
                text-align: center;
            }

            label {
                font-size: 1.5rem;
                font-weight: bold;
                margin: 0 0 30px 0;
            }

            input[type=email] {
                padding: 5px 10px;
                border-radius: 20px;
                height: 40px;
                border: 2px solid #ddd;
                border-bottom: 2px solid #ddd;
                width: 92%;
                margin: 10px 0 10px 0;
            }

            input[type=submit] {
                background-color: green;
                padding: 10px 10px;
                width: 100%;
                border-radius: 5px;
                border: none;
                cursor: pointer;
                color: white;
                font-weight: bold;
                font-size: 1rem;
            }
        </style>
    </head>
    <body>
        <form action="send.php" method="post">
            <label for="">Newsletter</label>
            <input type="email" name="email" id="" placeholder="adresse mail"><br>
            <input type="submit" name="submit" value="Submit">
        </form>
    </body>
</html>