CREATE TABLE `admin` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `firstname` TEXT NOT NULL,
  `lastname` TEXT NOT NULL,
  `username` TEXT NOT NULL,
  `password` TEXT NOT NULL,
  `status` TEXT NOT NULL,
  `joined_on` TEXT NOT NULL
) ;


CREATE TABLE `medicine` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `mname` TEXT NOT NULL,
  `mdescription` text NOT NULL DEFAULT '',
  `mcategory` TEXT NOT NULL,
  `added_by` TEXT NOT NULL,
  `status` TEXT NOT NULL DEFAULT 'Allowed',
  `image` TEXT NOT NULL
) ;


CREATE TABLE `patients` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `fname` TEXT NOT NULL,
  `lname` TEXT NOT NULL,
  `username` TEXT NOT NULL,
  `password` TEXT NOT NULL,
  `email` TEXT NOT NULL,
  `phone` INTEGER NOT NULL,
  `profile` TEXT NOT NULL,
  `joined_on` TEXT NOT NULL DEFAULT CURRENT_DATE,
  `address` TEXT NOT NULL
) ;


CREATE TABLE `practitioner` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `fname` TEXT NOT NULL,
  `lname` TEXT NOT NULL,
  `phone` INTEGER NOT NULL,
  `email` TEXT NOT NULL,
  `office_name` TEXT NOT NULL,
  `address` TEXT NOT NULL,
  `username` TEXT NOT NULL,
  `password` TEXT NOT NULL,
  `profile` TEXT NOT NULL,
  `professionality` TEXT NOT NULL,
  `bio` TEXT NOT NULL,
  `nida` TEXT NOT NULL,
  `businesslicense` TEXT NOT NULL,
  `facebook` TEXT NOT NULL,
  `twitter` TEXT NOT NULL,
  `joined_on` TEXT NOT NULL DEFAULT CURRENT_DATE,
  `is_new` INTEGER NOT NULL DEFAULT 0,
  `role` TEXT NOT NULL DEFAULT 'user',
  `license` TEXT NOT NULL,
  `verified` INTEGER NOT NULL DEFAULT 0
) ;


CREATE TABLE `reviews` (
  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
  `username` TEXT NOT NULL,
  `review_type` TEXT NOT NULL,
  `medicine_name` TEXT NOT NULL,
  `practitioner_name` TEXT NOT NULL,
  `review_description` TEXT NOT NULL,
  `submitted_on` TEXT NOT NULL DEFAULT CURRENT_DATE
) ;


