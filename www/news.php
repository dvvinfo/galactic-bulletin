<?php
require('config.php');
require_once ROOT_PATH . 'app/Controllers/NewsController.php';
$page_id = isset($_GET['id']) ? intval($_GET['id']) : null;

$news = null;
if ($page_id) {
  $news = NewsController::show($page_id);
}

$page_title = $news && !empty($news['title']) ? $news['title'] : 'Галактический вестник';
include(ROOT_PATH . 'templates/head.php');

?>
    <div class="wrapper">
      <?php include(ROOT_PATH . 'templates/header.php'); ?>

      <main class="main">
        <section class="article">
          <div class="container">
            <?php if (!$news): ?>
              <div class="breadcrumbs">
                <a class="breadcrumbs__link" href="./index.php">Главная</a>
                <span class="breadcrumbs__separator">/</span>
                <span class="breadcrumbs__current">Новость не найдена</span>
              </div>
              <div class="article-container">
                <h1 class="article-title">Новость не найдена</h1>
                <p>Извините, запрошенная новость не найдена.</p>
                <p><a href="index.php">Назад к новостям</a></p>
              </div>
            <?php else: ?>
              <div class="breadcrumbs">
                <a class="breadcrumbs__link" href="./index.php">Главная</a>
                <span class="breadcrumbs__separator">/</span>
                <span class="breadcrumbs__current"><?php echo htmlspecialchars($news['title']); ?></span>
              </div>
              <article class="article-container">
                <h1 class="article-title"><?php echo htmlspecialchars($news['title']); ?></h1>
                <div class="badge"><?php echo date('d.m.Y', strtotime($news['date'])); ?></div>
                <div class="article-content">
                  <div class="article-info">
                    <h2 class="article-info__title"><?php echo htmlspecialchars(strip_tags($news['announce'])); ?></h2>
                    <div class="article-info__text-container">
                      <?php echo $news['content']; ?>
                    </div>
                    <button class="btn">
                      <a class="article-info__link" href="./index.php">
                        <svg width="26" height="15" viewBox="0 0 26 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M0.293015 8.07106C-0.0975094 7.68054 -0.0975094 7.04737 0.293014 6.65685L6.65698 0.292887C7.0475 -0.0976379 7.68067 -0.097638 8.07119 0.292886C8.46171 0.683411 8.46171 1.31658 8.07119 1.7071L2.41434 7.36395L8.07119 13.0208C8.46171 13.4113 8.46171 14.0445 8.07119 14.435C7.68067 14.8255 7.0475 14.8255 6.65698 14.435L0.293015 8.07106ZM26 8.36395L1.00012 8.36395L1.00012 6.36395L26 6.36395L26 8.36395Z" fill="#841844"/>
                        </svg>
                        <span>Назад к новостям</span>
                      </a>
                    </button>
                  </div>
                  <div class="article-img">
                    <?php if (!empty($news['image'])): ?>
                      <img class="article-img__img" src="./images/news/<?php echo htmlspecialchars($news['image']); ?>" alt="article-img" />
                    <?php endif; ?>
                  </div>
                </div>
              </article>
            <?php endif; ?>
          </div>
        </section>
      </main>

 <?php include(ROOT_PATH . 'templates/footer.php'); ?>