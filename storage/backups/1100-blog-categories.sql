INSERT INTO `blog_categories` (`id`, `parent_id`, `title`, `slug`, `excerpt`, `body`, `featured_image`, `restricted`,`created_at`, `updated_at`)
VALUES (1, 0, 'متفرقه', 'uncategorized', NULL, NULL, NULL, 1, '2024-04-28 16:23:36', '2024-04-28 16:23:36'),
       (2, 0, 'اخبار برسا', 'news', NULL, NULL, NULL, 0, '2023-09-10 06:27:37', '2023-09-10 06:27:37'),
       (3, 0, 'مقالات', 'essay', NULL, NULL, NULL, 0, '2023-09-10 06:30:05', '2023-09-10 06:30:05'),
       (4, 3, 'مقالات دولت الکترونیک', 'essay-electronic-government', NULL, NULL, NULL, 0, '2023-09-10 06:30:47',
        '2023-09-10 06:30:47'),
       (5, 3, 'مقالات سیستم ساز', 'essay-system-maker', NULL, NULL, NULL, 0, '2023-09-10 06:31:21',
        '2023-09-10 06:31:21'),
       (6, 3, 'مقالات متفرقه', 'others-essay', NULL, NULL, NULL, 0, '2023-09-10 06:31:54', '2023-09-10 06:31:54'),
       (7, 0, 'مدیا', 'media', NULL, NULL, NULL, 0, '2024-07-07 21:54:58', '2024-07-07 21:54:58'),
       (8, 3, 'اتوماسیون اداری', 'automation', NULL, NULL, NULL, 0, '2025-01-18 05:51:49', '2025-01-18 07:41:48'),
       (9, 3, 'مدیریت هلدینگ', 'homding-mamangement', NULL, NULL, NULL, 0, '2025-01-25 03:37:47',
        '2025-01-25 03:37:47'),
       (10, 3, 'مقالات منابع انسانی', 'hr-cat', NULL, NULL, NULL, 0, '2025-02-01 01:33:26', '2025-03-08 04:04:29');
