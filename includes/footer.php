<footer class="footer">

    <div class="footer-container">


        <div class="footer-box">

            <h3>
                <?= e($site["nom_amicale"]) ?>
            </h3>

            <p>
                <?= e($site["slogan"]) ?>
            </p>

        </div>


        <div class="footer-box">

            <h3>
                Liens rapides
            </h3>

            <a href="index.php">
                Accueil
            </a>

            <a href="events.php">
                Événements
            </a>

            <a href="members.php">
                Membres
            </a>

            <a href="login.php">
                Connexion
            </a>

        </div>


        <div class="footer-box">

            <h3>
                Contact
            </h3>


            <?php if (!empty($site["adresse"])): ?>

                <p>
                    📍 <?= e($site["adresse"]) ?>
                </p>

            <?php endif; ?>


            <?php if (!empty($site["telephone"])): ?>

                <p>
                    📞 <?= e($site["telephone"]) ?>
                </p>

            <?php endif; ?>


            <?php if (!empty($site["email"])): ?>

                <p>
                    📧 <?= e($site["email"]) ?>
                </p>

            <?php endif; ?>

        </div>


    </div>


    <div class="footer-bottom">

        <p>
            © <?= date("Y") ?>
            <?= e($site["nom_amicale"]) ?>
            - Tous droits réservés
        </p>

    </div>

</footer>

</body>
</html>