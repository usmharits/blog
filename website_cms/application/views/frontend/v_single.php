<style>
    /* Style dasar untuk konten artikel */
    .single-post-header { padding: 20px 0; margin-bottom: 20px; }
    .single-post-title { font-size: 2.5rem; font-weight: 700; margin-bottom: 15px; }
    .post-meta-item { margin-right: 15px; color: #6c757d; font-size: 0.9rem; }
    .post-content { padding-top: 20px; font-size: 1.1rem; line-height: 1.8; }
    .post-content img { max-width: 100%; height: auto; margin: 20px 0; border-radius: 8px; }
    .category-badge { display: inline-block; background-color: var(--accent-color); color: #fff; padding: 6px 15px; border-radius: 50px; font-size: 0.8rem; font-weight: 600; text-decoration: none; margin-bottom: 15px; }
    .category-badge:hover { color: #fff; opacity: 0.9; }

    /* Style untuk sidebar */
    .sidebar .sidebar-item { margin-bottom: 30px; }
    .sidebar .sidebar-title { font-size: 1.2rem; font-weight: 600; padding-bottom: 10px; margin-bottom: 20px; border-bottom: 1px solid #444; color: var(--heading-color); }
    
    /* Style untuk form pencarian simpel */
    .sidebar .search-form input[type="text"] { width: 100%; border: 1px solid #e0e0e0; padding: 12px 20px; border-radius: 50px; font-size: 0.9rem; transition: all 0.3s; }
    .sidebar .search-form input[type="text"]:focus { outline: none; border-color: var(--accent-color); box-shadow: 0 0 0 3px rgba(var(--accent-color-rgb), 0.2); }
    
    /* Style untuk widget 'Artikel Terbaru' yang rapi */
    .sidebar .recent-posts .post-item { margin-bottom: 15px; }
    .sidebar .recent-posts .post-title { margin: 1rem 0; font-size: 1rem; }
    .sidebar .recent-posts .post-title a { font-weight: 500; line-height: 1.4; color: var(--default-color); transition: 0.3s; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sidebar .recent-posts .post-title a:hover { color: var(--accent-color); }

    /* [BARU] Style untuk Tombol Share Media Sosial */
    .post-share { border-top: 1px solid #444; margin-top: 30px; padding-top: 30px; }
    .post-share .share-title { font-size: 1.2rem; font-weight: 600; margin-bottom: 15px; }
    .post-share .share-buttons a { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; margin-right: 10px; color: #fff; text-decoration: none; transition: opacity 0.3s; }
    .post-share .share-buttons a:hover { opacity: 0.8; }
    .post-share .share-buttons a.facebook { background: #3b5998; }
    .post-share .share-buttons a.twitter { background: #1da1f2; }
    .post-share .share-buttons a.whatsapp { background: #25d366; }
    .post-share .share-buttons a.linkedin { background: #0077b5; }
</style>

<main class="main">
    <section id="single-post" class="single-post section">
        <div class="container">
            <div class="row">

                <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
                    <article class="post-entry">
                        <div class="single-post-header">
                            <a href="<?php echo base_url('kategori/' . $artikel->kategori_slug); ?>" class="category-badge"><?php echo html_escape($artikel->kategori_nama); ?></a>
                            <h1 class="single-post-title"><?php echo html_escape($artikel->artikel_judul); ?></h1>
                            <div class="post-meta d-flex align-items-center">
                                <div class="post-meta-item"><i class="bi bi-person"></i> <?php echo html_escape($artikel->pengguna_nama); ?></div>
                                <div class="post-meta-item"><i class="bi bi-clock"></i> <time datetime="<?php echo $artikel->artikel_tanggal; ?>"><?php echo date('d F Y', strtotime($artikel->artikel_tanggal)); ?></time></div>
                            </div>
                        </div>

                        <?php if($artikel->artikel_sampul != ""): ?>
                        <div class="post-img text-center mb-4">
                            <img src="<?php echo base_url('assets/sampul_pict/'. $artikel->artikel_sampul); ?>" alt="<?php echo html_escape($artikel->artikel_judul); ?>" class="img-fluid rounded shadow-sm">
                        </div>
                        <?php endif; ?>

                        <div class="post-content">
                            <?php echo html_entity_decode($artikel->artikel_konten); ?>
                        </div>

                        <div class="post-share">
                            <h4 class="share-title">Bagikan Artikel Ini:</h4>
                            <div class="share-buttons">
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo current_url(); ?>" target="_blank" class="share-btn facebook" title="Bagikan ke Facebook"><i class="bi bi-facebook"></i></a>
                                <a href="https://twitter.com/intent/tweet?url=<?php echo current_url(); ?>&text=<?php echo urlencode($artikel->artikel_judul); ?>" target="_blank" class="share-btn twitter" title="Bagikan ke Twitter"><i class="bi bi-twitter-x"></i></a>
                                <a href="https://api.whatsapp.com/send?text=<?php echo urlencode($artikel->artikel_judul . " " . current_url()); ?>" target="_blank" class="share-btn whatsapp" title="Bagikan ke WhatsApp"><i class="bi bi-whatsapp"></i></a>
                                <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo current_url(); ?>&title=<?php echo urlencode($artikel->artikel_judul); ?>" target="_blank" class="share-btn linkedin" title="Bagikan ke LinkedIn"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                        
                    </article>
                </div>

                <div class="col-lg-4">
                    <div class="sidebar">
                        
                        <div class="sidebar-item search-form">
                            <h3 class="sidebar-title">Pencarian</h3>
                            <form action="<?php echo base_url('search'); ?>" method="get" class="mt-3">
                                <input type="text" name="q" placeholder="Ketik lalu tekan Enter...">
                            </form>
                        </div>

                        <div class="sidebar-item recent-posts">
                            <h3 class="sidebar-title">Artikel Terbaru</h3>
                            <div class="mt-3">
                                <?php if (!empty($artikel_terbaru)): ?>
                                    <?php foreach($artikel_terbaru as $terbaru): ?>
                                        <div class="post-item">
                                            <h4 class="post-title">
                                                <a href="<?php echo base_url($terbaru->artikel_slug); ?>" title="<?php echo html_escape($terbaru->artikel_judul); ?>">
                                                    <?php echo html_escape($terbaru->artikel_judul); ?>
                                                </a>
                                            </h4>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted small">Tidak ada artikel lain.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                    </div></div>

            </div>
        </div>
    </section>
</main>