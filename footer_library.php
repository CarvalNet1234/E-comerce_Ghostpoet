<!-- Footer -->
<footer class="bg-black/90 border-t border-accent-orange/20 mt-16">
    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-accent-orange font-bold text-lg mb-4">
                    <?php echo ($idioma === 'pt') ? 'Ghost Poet' : 'Ghost Poet'; ?>
                </h3>
                <p class="text-text-light/70">
                    <?php echo ($idioma === 'pt') ? 'Sua livraria digital de poesia e literatura.' : 'Your digital bookstore for poetry and literature.'; ?>
                </p>
            </div>
            <div>
                <h3 class="text-accent-orange font-bold text-lg mb-4">
                    <?php echo ($idioma === 'pt') ? 'Links Úteis' : 'Useful Links'; ?>
                </h3>
                <ul class="space-y-2">
                    <li><a href="index.php" class="text-text-light/70 hover:text-accent-orange transition-colors"><?php echo ($idioma === 'pt') ? 'Início' : 'Home'; ?></a></li>
                    <li><a href="book-details.php" class="text-text-light/70 hover:text-accent-orange transition-colors"><?php echo ($idioma === 'pt') ? 'Livros' : 'Books'; ?></a></li>
                    <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li><a href="minha_biblioteca.php" class="text-text-light/70 hover:text-accent-orange transition-colors"><?php echo ($idioma === 'pt') ? 'Minha Biblioteca' : 'My Library'; ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div>
                <h3 class="text-accent-orange font-bold text-lg mb-4">
                    <?php echo ($idioma === 'pt') ? 'Contato' : 'Contact'; ?>
                </h3>
                <p class="text-text-light/70">
                    <?php echo ($idioma === 'pt') ? 'Email: contato@ghostpoet.com' : 'Email: contato@ghostpoet.com'; ?>
                </p>
                <div class="mt-4">
                    <p class="text-text-light/70 mb-2">
                        <?php echo ($idioma === 'pt') ? 'Siga nas redes sociais:' : 'Follow on social media:'; ?>
                    </p>
                    <div class="flex items-center space-x-4 text-text-light/70">
                        <a href="https://facebook.com/SEU_PERFIL" target="_blank" rel="noopener" class="hover:text-accent-orange transition-colors" aria-label="Facebook">
                            <i class="fa fa-facebook"></i>
                        </a>
                        <a href="https://instagram.com/SEU_PERFIL" target="_blank" rel="noopener" class="hover:text-accent-orange transition-colors" aria-label="Instagram">
                            <i class="fa fa-instagram"></i>
                        </a>
                        <a href="https://x.com/SEU_PERFIL" target="_blank" rel="noopener" class="hover:text-accent-orange transition-colors" aria-label="X (Twitter)">
                            <i class="fa fa-twitter"></i>
                        </a>
                        <a href="https://www.youtube.com/@SEU_CANAL" target="_blank" rel="noopener" class="hover:text-accent-orange transition-colors" aria-label="YouTube">
                            <i class="fa fa-youtube-play"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/SEU_PERFIL" target="_blank" rel="noopener" class="hover:text-accent-orange transition-colors" aria-label="LinkedIn">
                            <i class="fa fa-linkedin"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="border-t border-accent-orange/20 mt-8 pt-8 text-center text-text-light/50">
            <p>&copy; <?php echo date('Y'); ?> Ghost Poet. <?php echo ($idioma === 'pt') ? 'Todos os direitos reservados.' : 'All rights reserved.'; ?></p>
        </div>
    </div>
</footer>

