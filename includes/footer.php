</main>
    
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <span class="logo-text">Examlap</span>
                    <p>Générateur automatique de sujets d'examen</p>
                </div>
                
                <div class="footer-links">
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li><a href="create-exam.php">Créer un examen</a></li>
                            <li><a href="my-exams.php">Mes examens</a></li>
                        <?php else: ?>
                            <li><a href="login.php">Connexion</a></li>
                            <li><a href="register.php">Inscription</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> Examlap. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
    
    <script src="assets/js/script.js"></script>
    <script src="assets/js/all.js"></script>
</body>
</html>
