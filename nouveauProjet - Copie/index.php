<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouTube</title>
    <link rel="stylesheet" href="assets\CSS\style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

</head>
<body>
    <div class=navBar1>
        <div class="logo">
        <h1><i class="fa-solid fa-sliders" style="color: black"> </i><i class="fa-brands fa-youtube" style=" color: red"></i>YouTube</h1></div>
        <div class="recherche">
        <button>Rechercher</button>
        <input type="text" placeholder="Rechercher.....">
        </div>
    </div>
    <div class="navBar2">
        <nav>
            <ul>
                <li><a href="#"><i class="fa-solid fa-house" style=" color: black"></i><i>Accueil</i></a></li>
                <li><a href="#"><i class="fa-solid fa-video"style=" color: black"></i><i>Shorts</i></a></li>
                <li><a href="#"><i class="fa-solid fa-bell" style=" color: black"></i><i>Abonnements</i></a></li>
            </ul>
        </nav>
    </div>
    <div class="navBar3">
        <?php
        $liste = array("Tous","Musique","Mix","Rap Français","Accapela");
         for ($i = 0; $i<count($liste); $i++){?>
         <button><?php echo $liste[$i]?></button>
         <?php
        };
        ?>
    </div>
    <div class="content">

    <div class="video-grid">

        <div class="video-card">
            <div class="thumbnail"></div>
            <div class="video-info">
                <div class="video-details">
                    <h4>IZY INY  Live</h4>
                    <p>Chaîne musicale</p>
                </div>
            </div>
        </div>

        <div class="video-card">
            <div class="thumbnail"></div>
            <div class="video-info">
                <div class="video-details">
                    <h4>Rêve - Clip officiel</h4>
                    <p>Artiste</p>
                </div>
            </div>
        </div>

        <div class="video-card">
            <div class="thumbnail"></div>
            <div class="video-info">
                <div class="video-details">
                    <h4>Ma vie Merveilleuse - épisode complet</h4>
                    <p>Ma Série</p>
                </div>
            </div>
        </div>

        <div class="video-card">
            <div class="thumbnail"></div>
            <div class="video-info">
                <div class="video-details">
                    <h4>Catalina</h4>
                    <p>Ma Série</p>
                </div>
            </div>
        </div>

        <div class="video-card">
            <div class="thumbnail"></div>
            <div class="video-info">
                <div class="video-details">
                    <h4>Si seulement</h4>
                    <p>Musique</p>
                </div>
            </div>
        </div>

    </div>
</div>


</body>
</html>