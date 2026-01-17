<?php
require('config.php');
$page_title = 'Галактический вестник';
include(ROOT_PATH . 'templates/head.php');

?>

    <div class="wrapper">
<?php include(ROOT_PATH . 'templates/header.php'); ?>

      <main class="main">
        <?php
          require_once ROOT_PATH . 'app/Controllers/NewsController.php';
          $perPage = 4;
          $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
          $data = NewsController::index($page, $perPage);
          $news_list = $data['news_list'];
          $total = $data['total'];
          $totalPages = ($perPage > 0) ? max(1, (int)ceil($total / $perPage)) : 1;
          $latest = $data['latest'];
        ?>
        <section class="banner" <?php if ($latest && !empty($latest['image'])): ?>style="background-image: url('./images/news/<?php echo htmlspecialchars($latest['image']); ?>')"<?php endif; ?> >
          <div class="container banner__container">
            <?php if ($latest): ?>
              <a href="news.php?id=<?php echo $latest['id']; ?>" class="banner__title"><?php echo htmlspecialchars($latest['title']); ?></a>
              <p class="banner__text"><?php echo $latest['announce']; ?></p>
            <?php else: ?>
              <a href="#" class="banner__title">Возвращение этнографа</a>
              <p class="banner__text">Сегодня с Проксимы вернулась этнографическая экспедиция Джона Голдрама.</p>
            <?php endif; ?>
          </div>
        </section>
        <section class="news">
          <div class="container news__container">
            <h2 class="news-title">Новости</h2>
            <?php
              // данные уже получены через NewsController::index() выше
            ?>
            <div class="news-list">
              <?php include(ROOT_PATH . 'templates/news.php'); ?>
            </div>
            <div class="navigation">
              <?php
                $prev = $page - 1;
                $next = $page + 1;
              ?>
              <?php if ($page > 1): ?>
              <button class="navigation__btn-prev">
                <a href="?page=<?php echo $prev; ?>">
                  <span class="navigation__btn-current">
                    <svg width="17" height="15" viewBox="0 0 17 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M1 6.36401C0.447715 6.36401 -4.82823e-08 6.81173 0 7.36401C4.82823e-08 7.9163 0.447715 8.36401 1 8.36401L1 6.36401ZM16.466 8.07112C16.8565 7.68059 16.8565 7.04743 16.466 6.65691L10.102 0.292945C9.7115 -0.0975793 9.07834 -0.0975792 8.68781 0.292945C8.29729 0.68347 8.29729 1.31663 8.68781 1.70716L14.3447 7.36401L8.68781 13.0209C8.29729 13.4114 8.29729 14.0446 8.68781 14.4351C9.07834 14.8256 9.7115 14.8256 10.102 14.4351L16.466 8.07112ZM1 8.36401L15.7589 8.36401L15.7589 6.36401L1 6.36401L1 8.36401Z" fill="#841844"/>
                    </svg>
                  </span>
                </a>
              </button>
              <?php endif; ?>
              <?php for($i=1;$i<=$totalPages;$i++): ?>
                <a href="?page=<?php echo $i; ?>">
                  <button class="navigation__btn <?php if($i==$page) echo 'navigation__btn-current--active'; ?>">
                    <span class="navigation__btn-current"><?php echo $i; ?></span>
                  </button>
                </a>
              <?php endfor; ?>
              <?php if ($page < $totalPages): ?>
              <button class="navigation__btn-next">
                <a href="?page=<?php echo $next; ?>">
                  <span class="navigation__btn-current">
                    <svg width="17" height="15" viewBox="0 0 17 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M1 6.36401C0.447715 6.36401 -4.82823e-08 6.81173 0 7.36401C4.82823e-08 7.9163 0.447715 8.36401 1 8.36401L1 6.36401ZM16.466 8.07112C16.8565 7.68059 16.8565 7.04743 16.466 6.65691L10.102 0.292945C9.7115 -0.0975793 9.07834 -0.0975792 8.68781 0.292945C8.29729 0.68347 8.29729 1.31663 8.68781 1.70716L14.3447 7.36401L8.68781 13.0209C8.29729 13.4114 8.29729 14.0446 8.68781 14.4351C9.07834 14.8256 9.7115 14.8256 10.102 14.4351L16.466 8.07112ZM1 8.36401L15.7589 8.36401L15.7589 6.36401L1 6.36401L1 8.36401Z" fill="#841844"/>
                    </svg>
                  </span>
                </a>
              </button>
              <?php endif; ?>
            </div>
          </div>
        </section>
      </main>
 <?php include(ROOT_PATH . 'templates/footer.php'); ?>
