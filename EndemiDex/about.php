
<?php
session_start();
$isAdmin = !empty($_SESSION['admin_logged_in']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | EndemiDex</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">🐦 EndemiDex</div>

    <div class="nav-links">
        <a href="home.php">Home</a>
        <a href="about.php" class="active">About</a>

        <?php if ($isAdmin): ?>
            <a href="log_out.php">Logout</a>
        <?php else: ?>
            <a href="log_in.php">Login</a>
        <?php endif; ?>
    </div>
</nav>

<main class="home-page">

    <!-- PAGE HEADING -->

    <main class="hero">

        <p class="tagline">
            PHILIPPINE BIODIVERSITY DATABASE
        </p>

        <h1>
            Discover. Learn. Protect.<br>
            <span>Endemic Birds</span>
        </h1>

        <p class="description">
            Exploring and appreciating the unique birds that make the Philippines special.
        </p>

    </main>


<!-- WHAT IS ENDEMIDEX -->
<section class="about-section">

    <div class="about-content">

        <div class="about-text">

            <span class="section-label">GET TO KNOW US</span>

            <h2>What is <span>EndemiDex?</span></h2>

            <p>
                EndemiDex is a Philippine Endemic Birds Database
                that provides information about different bird
                species that can only be naturally found in the
                Philippines.
            </p>

            <p>
                Our website features 20 endemic bird species,
                including their scientific names, families,
                conservation statuses, local names, and regions
                where they can be found.
            </p>

        </div>

        <div class="about-image">

            <img
                src="https://images.openai.com/static-rsc-4/F3RvB27bqqnMzG2yUzhh4mwKrV7iQKXP8GFqcrcJ02vTNgxx4e-7Hb8i3dM_xRMl_6a5HQyl-cuZOMMaiQM3xkpQc9lxOb4G3pTbd8kze-6NjKBBS2RHTByhzSNNwntRyAOSg-IrnzJiYRt9fZSCVJmtbQRDeW-hPRO42sKx4ds?purpose=inline"
                alt="Philippine birding and wildlife"
            >
            <p>
            <a
                href="https://www.ornis-birding.com/tours/philippines-mindanao-camiguin"
                target="_blank"
                rel="noopener noreferrer"
            >
        </p>
                Explore the Mindanao and Camiguin Birding Tour →
            </a>

        </div>

    </div>

</section>


    <main class="hero">

        <p class="tagline">
            WHY WE CREATED THIS WEBSITE
        </p>

        <h1>
            Our Purpose<br>
            <span>Endemic Birds</span>
        </h1>

        <p class="description">
            Our purpose is to make information about Philippine endemic birds easier to access and understand. Through this website, users can explore different bird species, learn about their characteristics, and discover where they live.
        </p>

    </main>


<!-- WHY ENDEMIC BIRDS -->
<section class="about-section">

    <div class="about-content reverse">

        <div class="about-image">

            <img
                src="https://images.openai.com/static-rsc-4/7OmAVR9qVwj8DqJYosOCmDAXXgdCLka_QPAIu8H5NJuc5SF_A7bWQPbdDZZQjlFsJFVcjy3_UdBI9OWBIfUCXCzfbHhq1KIFgK5niN_Dyca-qQ9s1JuARzE3ymjq-QiFI-6ftPCWkL5kwC1rbdfnytZN4Qm0xoYSzUTODnoP33E?purpose=inline"
                alt="Luzon Bleeding-heart Dove"
            >
            <p>
            <a
                href="https://hanapphonline.com/the-luzon-bleeding-heart-dove/"
                target="_blank"
                rel="noopener noreferrer"
            >
        </p>
                Read about the Luzon Bleeding-heart Dove →
            </a>

        </div>

        <div class="about-text">

            <span class="section-label">
                UNIQUE PHILIPPINE WILDLIFE
            </span>

            <h2>Why <span>Endemic Birds?</span></h2>

            <p>
                Endemic birds are special because they naturally
                occur in a particular geographic location and
                nowhere else in the world.
            </p>

            <p>
                The Philippines is home to many unique bird
                species that contribute to its rich biodiversity.
            </p>

            <p>
                However, some of these birds face challenges
                such as habitat destruction, deforestation,
                and other environmental threats. Learning about
                them is one way to build awareness and encourage
                conservation.
            </p>

        </div>

    </div>

</section>






<!-- WHY THEY MATTER -->
<main class="home-page">

    <!-- PAGE HEADING -->

    <main class="hero">

        <p class="tagline">
            PROTECTING OUR NATURAL HERITAGE
        </p>

        <h1>
            Why Philippine Endemic Birds Matter<br>
        </h1>
            <p>Philippine endemic birds are an important part of the country's biodiversity. They contribute to the balance of nature and make the Philippines rich in unique wildlife.</p>

        <p class="description">
            and make the Philippines rich in unique wildlife. Learning about these birds helps people understand the importance of protecting their habitats and preserving wildlife for future generations.
        </p>
        <a
            href="https://www.rainforesttrust.org/urgent-projects/empowering-communities-to-save-the-philippine-eagle/"
            target="_blank"
            rel="noopener noreferrer"
            class="source-link"
        >
            Learn about Philippine Eagle conservation →
        </a>
        <p class="tagline">
            OUR GOAL
        </p>

        <h1>
            Our Mission<br>
        </h1>

        <p class="description">
            Our mission is to promote awareness and appreciation of Philippine endemic birds by providing reliable and accessible information. We hope that EndemiDex encourages people to learn more about our country's unique bird species and support their conservation.


        <a href="home.php" class="explore-btn">
            Explore the Birds
        </a>


    <h3>Endemi<span>Dex</span> 🐦</h3>

    <p>Discover. Learn. Protect.</p>

    <p>Philippine Endemic Birds Database</p>

    <small>© 2026 EndemiDex. All Rights Reserved.</small>


    </main>

    </div>

</section>

</body>
</html>