<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Category</title>
        <link rel="stylesheet" href="assets/bootstrap.min.css">
        <script src="assets/angular.min.js"></script>
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <script src="assets/angular-route.min.js"></script>
        <style>
            body{
                margin: 0;
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            .half-page-button{
                width: 45vw;
                height: 60vh;
                font-size: 24px;
                border : 1;
                border-radius: 5px;
                display: flex;
                justify-content: center;
                align-items: center;
                text-align: center;
                cursor: pointer;
            }
        </style>
    </head>
    <body>
            <div class="col-md-6 text-center">
                <a href="chome.php" class="text-light"><button class="btn btn-outline-primary half-page-button">Client</button></a>
            </div>
            <div class="col-md-6 text-center">
                <a href="profile.php" class="text-light"><button class="btn btn-outline-success half-page-button">Admin</button></a>
            </div>
    </body>
</html>