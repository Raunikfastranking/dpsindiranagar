<?php
$page = "detail";
include "includes/apis.php";
$blogData22 = $blogData;
$slug = $_GET['slug'] ?? null;
$selectedBlog = null;

// Find blog by slug
if (!empty($slug) && !empty($blogData22['data'])) {
    foreach ($blogData22['data'] as $blog) {
        if ($blog['slug'] === $slug) {
            $selectedBlog = $blog;
            break;
        }
    }
}


?>

<html lang="en">

<head>
    <base href="/">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $selectedBlog ? htmlspecialchars($selectedBlog['meta_title']) : 'Blog Detail' ?></title>
    <meta name="description" content="<?= $selectedBlog ? htmlspecialchars($selectedBlog['meta_description']) : 'Blog Detail' ?>">
    <meta name="keywords" content="">
    <?php include "includes/head.php" ?>

    <style>
        .blog-content {
            color: #334155;
            font-size: 16px;
            line-height: 1.8;
            word-break: break-word;
        }
        .blog-content p {
            margin-top: 0.85rem;
            margin-bottom: 0.85rem;
            line-height: 1.8;
            color: #334155;
        }
        .blog-content h1,
        .blog-content h2,
        .blog-content h3,
        .blog-content h4,
        .blog-content h5,
        .blog-content h6 {
            color: #1e293b;
            font-weight: 700;
            line-height: 1.35;
            margin-top: 2rem;
            margin-bottom: 0.75rem;
        }
        .blog-content h1 { font-size: 28px; }
        .blog-content h2 { font-size: 24px; }
        .blog-content h3 { font-size: 20px; }
        .blog-content h4 { font-size: 18px; }

        /* Lists and Bullets */
        .blog-content ul {
            list-style-type: disc !important;
            margin-top: 1rem !important;
            margin-bottom: 1rem !important;
            padding-left: 2rem !important;
        }
        .blog-content ol {
            list-style-type: decimal !important;
            margin-top: 1rem !important;
            margin-bottom: 1rem !important;
            padding-left: 2rem !important;
        }
        .blog-content li {
            white-space: normal !important;
            margin-bottom: 0.5rem !important;
            line-height: 1.7 !important;
            color: #334155 !important;
        }
        .blog-content li p {
            display: inline !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .blog-content li span {
            white-space: normal !important;
        }

        /* Links */
        .blog-content a {
            color: #005224;
            font-weight: 600;
            text-decoration: underline;
            transition: color 0.2s ease;
        }
        .blog-content a:hover {
            color: #003618;
        }

        /* Tables */
        .blog-content table {
            width: 100% !important;
            max-width: 100% !important;
            border-collapse: collapse !important;
            margin: 1.5rem 0 !important;
            font-size: 15px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            overflow: hidden !important;
            display: table !important;
        }
        .blog-content table col {
            width: auto !important;
        }
        .blog-content table tr {
            border-bottom: 1px solid #cbd5e1 !important;
        }
        .blog-content table tr:first-child td,
        .blog-content table tr:first-child th {
            background-color: #003618 !important;
            color: #ffffff !important;
            font-weight: 700 !important;
        }
        .blog-content table tr:first-child td p,
        .blog-content table tr:first-child td span,
        .blog-content table tr:first-child th p,
        .blog-content table tr:first-child th span {
            color: #ffffff !important;
            font-weight: 700 !important;
        }
        .blog-content table td,
        .blog-content table th {
            padding: 12px 16px !important;
            border: 1px solid #cbd5e1 !important;
            text-align: left !important;
            vertical-align: middle !important;
        }
        .blog-content table tr:nth-child(even):not(:first-child) {
            background-color: #f8fafc !important;
        }
        .blog-content table tr:hover:not(:first-child) {
            background-color: #f1f5f9 !important;
        }

        /* Images inside content */
        .blog-content img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin: 1.25rem 0;
        }

        /* Blockquote */
        .blog-content blockquote {
            border-left: 4px solid #003618;
            padding-left: 1.25rem;
            margin: 1.25rem 0;
            color: #475569;
            font-style: italic;
        }
    </style>


    <script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "BreadcrumbList",
  "itemListElement": [{
    "@type": "ListItem",
    "position": 1,
    "name": "Home",
    "item": "https://dpsindiranagar.com/"
  },{
    "@type": "ListItem",
    "position": 2,
    "name": "Blog",
    "item": "https://dpsindiranagar.com/blog"
  },{
    "@type": "ListItem",
    "position": 3,
    "name": "Post Title",
    "item": "https://dpsindiranagar.com/blog/post-slug"
  }]
}
</script>

</head>

<body>

    <?php include "includes/header.php"; ?>

    <div class="main relative sm:top-[20px] sm:mb-[120px] mx-0 sm:mx-2">
        <section class="mt-10 mb-10">
            <div class="xl:w-[1280px] lg:w-[1080px] sm:mx-auto mx-4 px-2">

                <?php if ($selectedBlog): ?>

                    

                    <!-- CATEGORIES -->
                    <div class="text-[#172B4D] text-[15px] tracking-[2px] mb-2">
                        CATEGORY:
                        <?php
                        $total = count($selectedBlog['categories']);
                        foreach ($selectedBlog['categories'] as $i => $cat): ?>
                            <strong><?= htmlspecialchars($cat['name']) ?><?= $i < $total - 1 ? ',' : '' ?></strong>
                        <?php endforeach; ?>
                    </div>

                    <!-- DATE -->
                    <?php
                    $date = $selectedBlog['date'] !== "0002-02-02"
                        ? $selectedBlog['date']
                        : $selectedBlog['created_at'];
                    ?>
                    <div class="text-[#172B4D] text-[15px] mb-1">
                        Published on <strong><?= date("d F Y", strtotime($date)) ?></strong>
                    </div>

                    <!-- TAGS -->
                    <div class="text-[#172B4D] text-[15px] mb-4">
                        Tags:
                        <?php
                        $total = count($selectedBlog['tag']);
                        foreach ($selectedBlog['tag'] as $i => $tag): ?>
                            <strong><?= htmlspecialchars($tag['name']) ?><?= $i < $total - 1 ? ',' : '' ?></strong>
                        <?php endforeach; ?>
                    </div>

                    <!-- MAIN TITLE -->
                    <h1 class="text-[#2B3C6B] text-[40px] font-bold leading-tight mb-4">
                        <?= htmlspecialchars($selectedBlog['main_title']) ?>
                    </h1>

                    <!-- MAIN DESCRIPTION -->
                    <?php if (!empty($selectedBlog['main_description'])): ?>
                        <div class="text-[#475569] text-[18px] sm:text-[20px] leading-relaxed mb-8">
                            <?= $selectedBlog['main_description'] ?>
                        </div>
                    <?php endif; ?>

                    <!-- BLOG SECTIONS -->
                    <?php foreach ($selectedBlog['blogdetails'] as $detail): ?>
                        <div class="mb-12">

                            <?php if (!empty($detail['image_url'])): ?>
                                <img src="<?= $detail['image_url'] ?>"
                                    alt="<?= cms_image_alt($detail, 'Blog Section Image') ?>"
                                    class="w-full mb-4 rounded-[10px]" />
                            <?php endif; ?>

                            <?php if (!empty($detail['title'])): ?>
                                <h2 class="text-[#2B3C6B] text-[28px] sm:text-[32px] md:leading-10 mt-3 font-semibold mb-4">
                                    <?= htmlspecialchars($detail['title']) ?>
                                </h2>
                            <?php endif; ?>

                            <?php
                            $desc = $detail['description'] ?? '';
                            // Clean rogue white-space: pre from pasted content
                            $desc = preg_replace('/white-space\s*:\s*pre;?/i', 'white-space: normal;', $desc);
                            ?>
                            <div class="blog-content w-full mt-2">
                                <?= $desc ?>
                            </div>

                        </div>
                    <?php endforeach; ?>

                <?php else: ?>
                    <p class="text-red-600 text-lg">No blog found for this slug.</p>
                <?php endif; ?>

            </div>
        </section>
    </div>

    <?php include "includes/footer.php"; ?>
    <?php include "includes/foot.php"; ?>

</body>

</html>