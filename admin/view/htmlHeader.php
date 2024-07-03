    <head>
        <title>Mirador Insights<?=(!empty($topOptions['name'])?" | ".$topOptions['name']:"");?></title>
        <meta charset="utf-8">
        <meta name="description" content="Mirador Health">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <link rel="icon" type="image/ico" href="<?=IMAGEURL?>favicon.ico"/>

        <link rel="stylesheet" href="<?=CSS?>select2.min.css">
        <link rel="stylesheet" href="<?=CSS?>daterangepicker.css">
        <link rel="stylesheet" href="<?=CSS?>fontawesome-free-all.min.css">
        <link rel="stylesheet" href="<?=CSS?>dataTables.bootstrap4.css">
        <link rel="stylesheet" href="<?=CSS?>responsive.bootstrap4.css">
        <link rel="stylesheet" href="<?=CSS?>buttons.bootstrap4.css">
        <link rel="stylesheet" href="<?=CSS?>adminlte.min.css">
        <link rel="stylesheet" href="<?=CSS?>bootstrap-datepicker.min.css">
        <link rel="stylesheet" href="<?=CSS?>font-awesome.min.css">
        <link rel="stylesheet" href="<?=CSS?>bootstrap-datepicker.min.css">
        <link rel="stylesheet" href="<?=CSS?>main.css?v=<?=VERSION?>">

        <?php
            $theme = "light";
            $logoUrl = IMAGEURL."logo_blue.png";
            if(isset($_SESSION["user"])){
                $cookie_name = $_SESSION["user"]->id ."::theme";
                echo "<script>var themeCookieName = '".$cookie_name."'</script>";
                if(isset($_COOKIE[$cookie_name]))
                    $theme = $_COOKIE[$cookie_name];
            }
            $themeCSS = CSS."main-".$theme.".css?v=".VERSION;
            if($theme == "dark")
                $logoUrl = IMAGEURL."logo_white.png";

            echo "<script>var activeTheme = '".$theme."'</script>";
        ?>
        <link rel="stylesheet" href="<?=$themeCSS?>">

        <link rel="stylesheet" href="<?=BASE_ADMIN?>fonts/stylesheet.css">
        <script>
            document.cookie = "screenWidth="+screen.width+";30;path=/";
        </script>
    </head>
