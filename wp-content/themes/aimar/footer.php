<?php
/**
 * Footer шаблон
 *
 * @package aimar
 */
?>

  
    
    <section id="footer">
        <footer class="site-footer">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-col brand-col">
                        <img
                          src="<?php echo get_template_directory_uri(); ?>/img/logo/logo.svg"
                          alt="AIMarketCap"
                          class="footer-logo"
                        />
                        <p class="footer-desc">
                            Лучший каталог ИИ сервисов и инструментов по категориям под любые
                            задачи
                        </p>
                        <div class="social-links">
                            <a href="#"><span class="icon"><img src="<?php echo get_template_directory_uri(); ?>/img/icons/tg-header.svg" alt=""></span></a>
                            <span class="divider">|</span>
                            <a href="#" class="email-link"
                              ><img src="<?php echo get_template_directory_uri(); ?>/img/icons/email.svg" alt="Email" />
                              info@aimarketcap.ru</a
                            >
                        </div>
                        <a href="#" class="btn-outline">Подписаться</a>
                    </div>

                    <div class="footer-col">
                        <a href="#" class="footer-link">Главная</a>
                        <a href="#" class="footer-link">Новости</a>
                        <a href="#" class="footer-link">Промпты</a>
                        <a href="#" class="footer-link">Рейтинг</a>
                    </div>

                    <div class="footer-col">
                        <a href="#" class="footer-link">Нейросети</a>
                        <a href="#" class="footer-link sub-link">Бесплатные ИИ</a>
                        <a href="#" class="footer-link sub-link">Для бизнеса</a>
                        <a href="#" class="footer-link sub-link">ИИ для учебы</a>
                        <a href="#" class="footer-link sub-link">Программирование</a>
                        <a href="#" class="footer-link sub-link">Текст</a>
                        <a href="#" class="footer-link sub-link">Фото</a>
                    </div>

                    <div class="footer-col">
                        <a href="#" class="footer-link">Статьи</a>
                        <a href="#" class="footer-link sub-link">Сравнения</a>
                        <a href="#" class="footer-link sub-link">Гайды</a>
                        <a href="#" class="footer-link sub-link">Подборки</a>
                    </div>
                </div>

                <div class="footer-bottom">
                    <p>AIMarketCap © 2026</p>
                </div>
            </div>
        </footer>
    </section>

    <?php wp_footer(); ?>
</body>
</html>