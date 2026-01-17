<?php
if (empty($news_list) || !is_array($news_list)) {
    echo '<p>Новостей нет.</p>';
    return;
}
foreach ($news_list as $item): ?>
<article class="news-item">
  <a href="news.php?id=<?php echo $item['id']; ?>" class="news-item__link">
    <div class="news-item__content">
      <div class="badge"><?php echo date('d.m.Y', strtotime($item['date'])); ?></div>
      <h3 class="news-item__title"><?php echo htmlspecialchars($item['title']); ?></h3>
      <p class="news-item__text"><?php echo $item['announce']; ?></p>
    </div>
    <button class="btn news__button">
      <span class="news__link"><span>Подробнее</span>
        <svg class="news__svg" width="26" height="15" viewBox="0 0 26 15" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M25.707 8.07106C26.0975 7.68054 26.0975 7.04737 25.707 6.65685L19.343 0.292887C18.9525 -0.0976379 18.3193 -0.097638 17.9288 0.292886C17.5383 0.683411 17.5383 1.31658 17.9288 1.7071L23.5857 7.36395L17.9288 13.0208C17.5383 13.4113 17.5383 14.0445 17.9288 14.435C18.3193 14.8255 18.9525 14.8255 19.343 14.435L25.707 8.07106ZM-8.74228e-08 8.36395L24.9999 8.36395L24.9999 6.36395L8.74228e-08 6.36395L-8.74228e-08 8.36395Z" fill="#841844"/>
        </svg>
</span>
    </button>
  </a>
</article>
<?php endforeach; ?>