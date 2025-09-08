-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.2
-- Время создания: Апр 15 2025 г., 18:48
-- Версия сервера: 8.2.0
-- Версия PHP: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `FotoFlow`
--

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Природа', 'Пейзажи, которые захватывают дух: горные вершины, бескрайние леса, зеркальная гладь озер и бурные водопады. Фотографии, передающие гармонию и мощь природы, смену времен года, игру света и тени, а также уникальные моменты, которые можно увидеть только в дикой природе.'),
(2, 'Город', 'Урбанистические пейзажи, архитектурные шедевры и динамика городской жизни. Фотографии, которые показывают ритм мегаполисов, уют маленьких улочек, яркие огни ночных городов и контрасты современной цивилизации. Это кадры, рассказывающие истории о людях, культуре и духе времени.'),
(3, 'Животные', 'Фотографии, запечатлевшие удивительный мир фауны. От милых домашних питомцев до диких обитателей лесов, пустынь и океанов. Кадры, передающие эмоции, грацию и красоту животных в их естественной среде или в моменты взаимодействия с человеком.');

-- --------------------------------------------------------

--
-- Структура таблицы `comments`
--

CREATE TABLE `comments` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `photo_id` int DEFAULT NULL,
  `text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `uploaded_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `photo_id`, `text`, `uploaded_at`) VALUES
(1, 5, NULL, 'Милая!', '2025-04-11 18:55:41'),
(2, 5, 5, 'Классная!', '2025-04-11 19:05:33'),
(3, 5, 5, 'Что жуёт?', '2025-04-11 19:06:31'),
(4, 4, 5, 'Похож на меня!', '2025-04-11 19:08:36');

-- --------------------------------------------------------

--
-- Структура таблицы `photos`
--

CREATE TABLE `photos` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `category_id` int DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `file_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `uploaded_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `file_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `photos`
--

INSERT INTO `photos` (`id`, `user_id`, `category_id`, `title`, `description`, `file_path`, `uploaded_at`, `file_name`) VALUES
(4, 4, 2, 'Нальчик', 'Мой родной город', 'images/Город/Ale_нальчик.png', '2025-03-13 08:32:26', 'Ale_нальчик.png'),
(5, 4, 3, 'Шиншила', 'Милый пуховичок', 'images/Животные/Ale_animal-1.jpg', '2025-03-13 08:39:25', 'Ale_animal-1.jpg'),
(7, 4, 3, 'Собака', 'Золотой', 'images/Животные/Ale_animal-3.jpg', '2025-03-13 08:40:32', 'Ale_animal-3.jpg'),
(8, 4, 2, 'Москва', 'Столица', 'images/Город/Ale_88a0e8fa-74e3-5880-ba16-b875262abab7.jpg', '2025-03-13 09:57:48', 'Ale_88a0e8fa-74e3-5880-ba16-b875262abab7.jpg'),
(9, 4, 2, 'Омск', 'Где-то', 'images/Город/Ale_VSduBZrLomrfKiGY3VVTazsHMgMVNcGGGtFXU0eTCC676anZUsOr9odK8XRx_uZ8msIDeUtUFqPWUat-dz1LeIiu.jpg', '2025-03-13 09:58:10', 'Ale_VSduBZrLomrfKiGY3VVTazsHMgMVNcGGGtFXU0eTCC676anZUsOr9odK8XRx_uZ8msIDeUtUFqPWUat-dz1LeIiu.jpg'),
(10, 4, 1, 'Хвойный лес', 'Там колется', 'images/Природа/Ale_czifrovoj-les-rossii-za-7-mlrd-rublej.jpg', '2025-03-13 09:58:33', 'Ale_czifrovoj-les-rossii-za-7-mlrd-rublej.jpg'),
(11, 4, 1, 'Степь', 'Там пусто', 'images/Природа/Ale_4350.jpg', '2025-03-13 09:59:04', 'Ale_4350.jpg'),
(12, 4, 1, 'Река', 'Я узник', 'images/Природа/Ale_a8e75266-67d7-5199-a23d-97227fdb2f20.jpg', '2025-03-13 10:00:03', 'Ale_a8e75266-67d7-5199-a23d-97227fdb2f20.jpg'),
(17, 5, 3, 'Змея', 'Смея', 'images/Животные/Admin_fxc7f1p6tc7qsi8i9tpta60ib9zvjeky.jpg', '2025-03-14 05:51:35', 'Admin_fxc7f1p6tc7qsi8i9tpta60ib9zvjeky.jpg');

-- --------------------------------------------------------

--
-- Структура таблицы `reports`
--

CREATE TABLE `reports` (
  `id` int NOT NULL,
  `photo_id` int NOT NULL,
  `user_id` int NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','reviewed','dismissed') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `reports`
--

INSERT INTO `reports` (`id`, `photo_id`, `user_id`, `reason`, `details`, `status`, `created_at`) VALUES
(1, 8, 4, 'Неприемлемый контент', 'Отвратительно.', 'dismissed', '2025-04-15 15:42:47'),
(2, 8, 4, 'Нарушение авторских прав', 'Моя фотка', 'dismissed', '2025-04-15 15:44:22');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `login` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` tinyint DEFAULT '0',
  `avatar_path` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'avatars/default_avatar.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `email`, `password`, `role`, `avatar_path`) VALUES
(4, 'Ale', 'rustam@kbr.ru', '$2y$10$mgl41c4vWNpU9SdQ1yM24.eSMmTw9s9Oxdh0ayYsOW1NVOTPw.GcO', 0, 'avatars/default_avatar.png'),
(5, 'Admin', 'admin@fotoflow.com', '$2y$10$fRxKMa.KR2ZxtRSkbjUQe.lEmBddjAPJswe1Y/hOgvAMetUhybzFO', 1, 'avatars/avatar_5_1744569754.jpg');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Индексы таблицы `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `photo_id` (`photo_id`);

--
-- Индексы таблицы `photos`
--
ALTER TABLE `photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Индексы таблицы `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `photo_id` (`photo_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `photos`
--
ALTER TABLE `photos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT для таблицы `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`photo_id`) REFERENCES `photos` (`id`);

--
-- Ограничения внешнего ключа таблицы `photos`
--
ALTER TABLE `photos`
  ADD CONSTRAINT `photos_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `photos_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`photo_id`) REFERENCES `photos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reports_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
