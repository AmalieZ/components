<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/header.php';
?>

<section>
    <?php
    $posts = [
            [
                    'title' => 'post 1',
                    'content' => 'content 1'
            ],
            ['title' => 'post 2', 'content' => 'content 2'],
    ];

    foreach ($posts as $post) {

        $title = $post['title'];
        $content = $post['content'];

        require __DIR__ . '/post.php';
    }
    ?>
</section>

<div>
    <?php
    x();
    ?>
</div>
toto je část body

<?php
require_once __DIR__ . '/footer.php';
