-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 19, 2025 at 07:11 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `prerack_publicity`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` bigint(20) NOT NULL,
  `username` varchar(255) NOT NULL,
  `role_id` tinyint(1) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `is_active` char(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`id`, `username`, `role_id`, `email`, `password`, `is_active`, `created_at`, `modified_at`) VALUES
(1, 'admin', 9, 'admin@gmail.com', '21232f297a57a5a743894a0e4a801fc3', '1', '2018-12-29 06:40:08', '2025-02-18 10:29:57');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin_black`
--

CREATE TABLE `tbl_admin_black` (
  `id` bigint(20) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `is_active` char(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_admin_black`
--

INSERT INTO `tbl_admin_black` (`id`, `username`, `email`, `password`, `is_active`, `created_at`, `modified_at`) VALUES
(1, 'admin', 'adminblack@gmail.com', '21232f297a57a5a743894a0e4a801fc3', '1', '2018-12-29 06:40:08', '2025-02-11 08:59:34');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bank_details`
--

CREATE TABLE `tbl_bank_details` (
  `id` int(11) NOT NULL,
  `bank_name` longtext NOT NULL,
  `ac_holder_name` longtext NOT NULL,
  `bank_ac` text NOT NULL,
  `bank_ifsc` longtext NOT NULL,
  `pan_no` longtext NOT NULL,
  `gst_in` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_bank_details_black`
--

CREATE TABLE `tbl_bank_details_black` (
  `id` int(11) NOT NULL,
  `bank_name` longtext NOT NULL,
  `ac_holder_name` longtext NOT NULL,
  `bank_ac` text NOT NULL,
  `bank_ifsc` longtext NOT NULL,
  `pan_no` longtext NOT NULL,
  `gst_in` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cash_voucher`
--

CREATE TABLE `tbl_cash_voucher` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `party_id` text NOT NULL,
  `total_amount` text NOT NULL,
  `debit_amount` text NOT NULL,
  `pending_amount` text NOT NULL,
  `date` date NOT NULL,
  `type` text NOT NULL,
  `remark` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tbl_cash_voucher`
--

INSERT INTO `tbl_cash_voucher` (`id`, `com_id`, `party_id`, `total_amount`, `debit_amount`, `pending_amount`, `date`, `type`, `remark`, `last_update`) VALUES
(1, 1, '1', '12222', '121212', '21212', '2025-02-12', 'cash', '[ ccdcdsc ]', '2025-02-12 11:15:11');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cash_voucher_black`
--

CREATE TABLE `tbl_cash_voucher_black` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `party_id` text NOT NULL,
  `total_amount` text NOT NULL,
  `debit_amount` text NOT NULL,
  `pending_amount` text NOT NULL,
  `date` date NOT NULL,
  `type` text NOT NULL,
  `remark` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_clients`
--

CREATE TABLE `tbl_clients` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `party_name` longtext NOT NULL,
  `address` longtext NOT NULL,
  `city` text NOT NULL,
  `pincode` text NOT NULL,
  `mobile_no` text NOT NULL,
  `email` text NOT NULL,
  `gst_in_no` text NOT NULL,
  `party_status` text NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_clients`
--

INSERT INTO `tbl_clients` (`id`, `com_id`, `party_name`, `address`, `city`, `pincode`, `mobile_no`, `email`, `gst_in_no`, `party_status`, `status`, `last_update`) VALUES
(1, 1, 'riddhi', 'rajkot', 'Rajkot', '360005', '9316242006', 'riddhi4124@gmail.com', '22AAAAA0000A1Z5', 'Sell', 'Active', '2025-02-12 07:34:05'),
(2, 2, 'dhruvi', 'rajkot', 'Rajkot', '360005', '8780431581', 'dhruvi2605@gmail.com', '22AAAAA0000A1Z4', 'Sell', 'Active', '2025-02-12 10:22:59'),
(3, 3, 'dhruvi', 'rajkot', 'Rajkot', '360005', '9316242006', 'zeel@gmail.com', '22AAAAA0000A1Z5', 'Sell', 'Active', '2025-02-15 11:05:06');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_clients_black`
--

CREATE TABLE `tbl_clients_black` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `party_name` longtext NOT NULL,
  `address` longtext NOT NULL,
  `city` text NOT NULL,
  `pincode` text NOT NULL,
  `mobile_no` text NOT NULL,
  `email` text NOT NULL,
  `gst_in_no` text NOT NULL,
  `party_status` text NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_company`
--

CREATE TABLE `tbl_company` (
  `id` int(11) NOT NULL,
  `gstin` text NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `owner_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `address1` longtext NOT NULL,
  `pincode` text NOT NULL,
  `city` text NOT NULL,
  `state` text NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `cm_password` text NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_company`
--

INSERT INTO `tbl_company` (`id`, `gstin`, `company_name`, `role_id`, `image`, `owner_name`, `email`, `phone`, `address1`, `pincode`, `city`, `state`, `password`, `cm_password`, `status`, `last_update`) VALUES
(1, '22AAAAA0000A1Z5', 'ocean infotech', 8, '1739532147_c_logo1-removebg-preview.png', 'sandip patel', 'admin123@gmail.com', '7861828208', 'rajkot', '360005', 'Rajkot', 'Gujarat', '25f9e794323b453885f5181f1b624d0b', '123456789', 'Active', '2025-02-17 12:25:00'),
(3, '22AAAAA0000A1Z8', 'avanish', 7, '1739529233_c_logo1-removebg-preview.png', 'avanish', 'khushu@gmail.com', '8780431581', 'fdgdgdfgf', '360005', 'Rajkot', 'Gujarat', '202cb962ac59075b964b07152d234b70', '123', 'Active', '2025-02-17 11:21:47');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_company_black`
--

CREATE TABLE `tbl_company_black` (
  `id` int(11) NOT NULL,
  `gstin` text NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `owner_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `address1` longtext NOT NULL,
  `pincode` text NOT NULL,
  `city` text NOT NULL,
  `state` text NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `cm_password` text NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_person_name`
--

CREATE TABLE `tbl_person_name` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `person_name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `lastupdate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_person_name`
--

INSERT INTO `tbl_person_name` (`id`, `com_id`, `person_name`, `phone`, `status`, `lastupdate`) VALUES
(1, 1, 'riddhi', '7861828208', 'Active', '2025-02-12 07:38:45'),
(2, 2, 'dhruvi', '8780431581', 'Active', '2025-02-14 04:24:28'),
(3, 3, 'dhruvi', '93162420099', 'Active', '2025-02-14 11:05:44');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_person_name_black`
--

CREATE TABLE `tbl_person_name_black` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `person_name` varchar(255) NOT NULL,
  `phone` text NOT NULL,
  `status` varchar(255) NOT NULL,
  `lastupdate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_details`
--

CREATE TABLE `tbl_product_details` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `product_name` longtext NOT NULL,
  `hsn_code` text NOT NULL,
  `purchase_price` float NOT NULL,
  `sales_price` float NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product_details`
--

INSERT INTO `tbl_product_details` (`id`, `com_id`, `product_name`, `hsn_code`, `purchase_price`, `sales_price`, `status`, `last_update`) VALUES
(1, 1, 'abc', '8481 ', 123, 345, 'Active', '2025-02-12 07:40:03'),
(2, 1, 'def', '84814', 123, 122, 'Active', '2025-02-12 11:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_details_black`
--

CREATE TABLE `tbl_product_details_black` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `product_name` longtext NOT NULL,
  `hsn_code` text NOT NULL,
  `purchase_price` float NOT NULL,
  `sales_price` float NOT NULL,
  `status` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_invoice`
--

CREATE TABLE `tbl_purchase_invoice` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `parsion_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `address` longtext NOT NULL,
  `invioce_no` varchar(255) NOT NULL,
  `bill_date` date NOT NULL,
  `rca_no` text NOT NULL,
  `state` longtext NOT NULL,
  `gst_in_no` text NOT NULL,
  `term_con` longtext NOT NULL,
  `sgst` text NOT NULL,
  `cgst` text NOT NULL,
  `total` text NOT NULL,
  `grand_total` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Pending',
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_purchase_invoice`
--

INSERT INTO `tbl_purchase_invoice` (`id`, `com_id`, `parsion_id`, `vendor_id`, `address`, `invioce_no`, `bill_date`, `rca_no`, `state`, `gst_in_no`, `term_con`, `sgst`, `cgst`, `total`, `grand_total`, `status`, `last_update`) VALUES
(2, 1, 0, 1, 'rajkot', 'IO-002', '2025-02-14', 'No', 'Gujarat', '', '* Please Accept Purchase Order of above Designing, Advertising, Printing as per instruction given.\r\n                                                                        * If Designing, Advertising, Printing is not done as per Purchase Order.Kindly Stop the PO & give Quick Feedback to us.\r\n                                                                        * All Disputes, If any arising out of this Order will be subject to exclusive jurisdiction of Rajkot Courts only.* E. & O.E.\r\n                                                                        * Send Invoice Along with the Start Date And End Date Photographs with News Paper. Within Due date of TDS before 05th date of every Next month\r\n                                                                ', '₹17220.00', '₹17220.00', '₹123000.00', '₹157440.00', 'Completed', '2025-02-14 12:09:08');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_invoice_black`
--

CREATE TABLE `tbl_purchase_invoice_black` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `parsion_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `address` longtext NOT NULL,
  `invioce_no` varchar(255) NOT NULL,
  `bill_date` date NOT NULL,
  `rca_no` text NOT NULL,
  `state` longtext NOT NULL,
  `gst_in_no` text NOT NULL,
  `term_con` longtext NOT NULL,
  `sgst` text NOT NULL,
  `cgst` text NOT NULL,
  `total` text NOT NULL,
  `grand_total` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Pending',
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_invoice_product`
--

CREATE TABLE `tbl_purchase_invoice_product` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `hsn_code` longtext NOT NULL,
  `rate` int(11) NOT NULL,
  `gst_rate` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `net_amount` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_purchase_invoice_product`
--

INSERT INTO `tbl_purchase_invoice_product` (`id`, `vendor_id`, `description`, `hsn_code`, `rate`, `gst_rate`, `quantity`, `net_amount`) VALUES
(1, 1, '2', '8481 ', 123, 0, 1, '123.00'),
(2, 1, '2', '8481 ', 123, 0, 1, ''),
(3, 2, '2', '8481 ', 123, 28, 1000, '123000.00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_invoice_product_black`
--

CREATE TABLE `tbl_purchase_invoice_product_black` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `hsn_code` longtext NOT NULL,
  `rate` int(11) NOT NULL,
  `gst_rate` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `net_amount` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_lasser`
--

CREATE TABLE `tbl_purchase_lasser` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `total_amount` text NOT NULL,
  `debit_amount` text NOT NULL,
  `pending_amount` text NOT NULL,
  `date` date NOT NULL,
  `type` text NOT NULL,
  `remark` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_purchase_lasser`
--

INSERT INTO `tbl_purchase_lasser` (`id`, `com_id`, `vendor_id`, `total_amount`, `debit_amount`, `pending_amount`, `date`, `type`, `remark`, `last_update`) VALUES
(1, 3, 4, '₹123.00', '₹123.00', '0', '2025-02-14', 'BANK', '[Payment Payable in prerack ]', '2025-02-14 10:00:40'),
(2, 1, 1, '₹157440.00', '₹157440.00', '0', '2025-02-14', 'BANK', '[Payment Payable in prerack ]', '2025-02-14 12:09:10');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_lasser_black`
--

CREATE TABLE `tbl_purchase_lasser_black` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `total_amount` text NOT NULL,
  `debit_amount` text NOT NULL,
  `pending_amount` text NOT NULL,
  `date` date NOT NULL,
  `type` text NOT NULL,
  `remark` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_order`
--

CREATE TABLE `tbl_purchase_order` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `parsion_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `address` longtext NOT NULL,
  `order_no` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `rca_no` text NOT NULL,
  `state` longtext NOT NULL,
  `gst_in_no` text NOT NULL,
  `term_con` longtext NOT NULL,
  `sgst` text NOT NULL,
  `cgst` text NOT NULL,
  `total` text NOT NULL,
  `grand_total` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Pending',
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_purchase_order`
--

INSERT INTO `tbl_purchase_order` (`id`, `com_id`, `parsion_id`, `vendor_id`, `address`, `order_no`, `date`, `rca_no`, `state`, `gst_in_no`, `term_con`, `sgst`, `cgst`, `total`, `grand_total`, `status`, `last_update`) VALUES
(1, 0, 0, 1, 'rajkot', 'ON-001', '2025-02-12', 'No', 'Gujarat', '', '* Please Accept Purchase Order of above Designing, Advertising, Printing as per instruction given.\r\n                                                                        * If Designing, Advertising, Printing is not done as per Purchase Order.Kindly Stop the PO & give Quick Feedback to us.\r\n                                                                        * All Disputes, If any arising out of this Order will be subject to exclusive jurisdiction of Rajkot Courts only.* E. & O.E.\r\n                                                                        * Send Invoice Along with the Start Date And End Date Photographs with News Paper. Within Due date of TDS before 05th date of every Next month\r\n                                                                ', '₹7.38', '₹7.38', '₹123.00', '₹138.00', 'Pending', '2025-02-12 12:16:56'),
(2, 3, 0, 4, 'rajkot', 'ON-002', '2025-02-14', 'No', 'Gujarat', '', '* Please Accept Purchase Order of above Designing, Advertising, Printing as per instruction given.\r\n                                                                        * If Designing, Advertising, Printing is not done as per Purchase Order.Kindly Stop the PO & give Quick Feedback to us.\r\n                                                                        * All Disputes, If any arising out of this Order will be subject to exclusive jurisdiction of Rajkot Courts only.* E. & O.E.\r\n                                                                        * Send Invoice Along with the Start Date And End Date Photographs with News Paper. Within Due date of TDS before 05th date of every Next month\r\n                                                                ', '₹0.00', '₹0.00', '₹123.00', '₹123.00', 'Created', '2025-02-14 10:00:27'),
(3, 1, 0, 1, 'rajkot', 'ON-003', '2025-02-14', 'No', 'Gujarat', '', '* Please Accept Purchase Order of above Designing, Advertising, Printing as per instruction given.\r\n                                                                        * If Designing, Advertising, Printing is not done as per Purchase Order.Kindly Stop the PO & give Quick Feedback to us.\r\n                                                                        * All Disputes, If any arising out of this Order will be subject to exclusive jurisdiction of Rajkot Courts only.* E. & O.E.\r\n                                                                        * Send Invoice Along with the Start Date And End Date Photographs with News Paper. Within Due date of TDS before 05th date of every Next month\r\n                                                                ', '₹17220.00', '₹17220.00', '₹123000.00', '₹157440.00', 'Created', '2025-02-14 12:09:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_order_black`
--

CREATE TABLE `tbl_purchase_order_black` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `parsion_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `address` longtext NOT NULL,
  `order_no` varchar(255) NOT NULL,
  `bill_date` date NOT NULL,
  `rca_no` text NOT NULL,
  `state` longtext NOT NULL,
  `gst_in_no` text NOT NULL,
  `term_con` longtext NOT NULL,
  `sgst` text NOT NULL,
  `cgst` text NOT NULL,
  `total` text NOT NULL,
  `grand_total` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Pending',
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_order_product`
--

CREATE TABLE `tbl_purchase_order_product` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `hsn_code` longtext NOT NULL,
  `rate` int(11) NOT NULL,
  `gst_rate` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `net_amount` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_purchase_order_product`
--

INSERT INTO `tbl_purchase_order_product` (`id`, `vendor_id`, `description`, `hsn_code`, `rate`, `gst_rate`, `quantity`, `net_amount`) VALUES
(1, 1, '2', '8481 ', 123, 12, 1, '123.00'),
(2, 2, '2', '8481 ', 123, 0, 1, '123.00'),
(4, 3, '2', '8481 ', 123, 28, 1000, '123000.00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_order_product_black`
--

CREATE TABLE `tbl_purchase_order_product_black` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `hsn_code` longtext NOT NULL,
  `rate` int(11) NOT NULL,
  `gst_rate` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `net_amount` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_quotation`
--

CREATE TABLE `tbl_purchase_quotation` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `vendor_id` longtext NOT NULL,
  `address` longtext NOT NULL,
  `quotation_no` text NOT NULL,
  `date` date NOT NULL,
  `rca_no` text NOT NULL,
  `state` longtext NOT NULL,
  `gst_in_no` text NOT NULL,
  `term_con` longtext NOT NULL,
  `sgst` text NOT NULL,
  `cgst` text NOT NULL,
  `total` text NOT NULL,
  `grand_total` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Pending',
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_purchase_quotation`
--

INSERT INTO `tbl_purchase_quotation` (`id`, `com_id`, `vendor_id`, `address`, `quotation_no`, `date`, `rca_no`, `state`, `gst_in_no`, `term_con`, `sgst`, `cgst`, `total`, `grand_total`, `status`, `last_update`) VALUES
(1, 0, '1', 'rajkot', 'QN-001', '2025-02-12', 'No', 'Gujarat', '', '* Please Accept Purchase Order of above Designing, Advertising, Printing as per instruction given.\r\n                                                                        * If Designing, Advertising, Printing is not done as per Purchase Order.Kindly Stop the PO & give Quick Feedback to us.\r\n                                                                        * All Disputes, If any arising out of this Order will be subject to exclusive jurisdiction of Rajkot Courts only.* E. & O.E.\r\n                                                                        * Send Invoice Along with the Start Date And End Date Photographs with News Paper. Within Due date of TDS before 05th date of every Next month\r\n                                                                ', '₹7.38', '₹7.38', '₹123.00', '₹138.00', 'Created', '2025-02-12 12:16:46'),
(2, 3, '4', 'rajkot', 'QN-002', '2025-02-14', 'No', 'Gujarat', '', '* Please Accept Purchase Order of above Designing, Advertising, Printing as per instruction given.\r\n                                                                        * If Designing, Advertising, Printing is not done as per Purchase Order.Kindly Stop the PO & give Quick Feedback to us.\r\n                                                                        * All Disputes, If any arising out of this Order will be subject to exclusive jurisdiction of Rajkot Courts only.* E. & O.E.\r\n                                                                        * Send Invoice Along with the Start Date And End Date Photographs with News Paper. Within Due date of TDS before 05th date of every Next month\r\n                                                                ', '₹0.00', '₹0.00', '₹123.00', '₹123.00', 'Created', '2025-02-14 10:00:18'),
(4, 1, '1', 'rajkot', 'QN-004', '2025-02-14', 'No', 'Gujarat', '', '* Please Accept Purchase Order of above Designing, Advertising, Printing as per instruction given.\r\n                                                                        * If Designing, Advertising, Printing is not done as per Purchase Order.Kindly Stop the PO & give Quick Feedback to us.\r\n                                                                        * All Disputes, If any arising out of this Order will be subject to exclusive jurisdiction of Rajkot Courts only.* E. & O.E.\r\n                                                                        * Send Invoice Along with the Start Date And End Date Photographs with News Paper. Within Due date of TDS before 05th date of every Next month\r\n                                                                ', '₹17220.00', '₹17220.00', '₹123000.00', '₹157440.00', 'Created', '2025-02-14 12:05:25');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_quotation_black`
--

CREATE TABLE `tbl_purchase_quotation_black` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `vendor_id` longtext NOT NULL,
  `address` longtext NOT NULL,
  `quotation_no` text NOT NULL,
  `date` date NOT NULL,
  `rca_no` text NOT NULL,
  `state` longtext NOT NULL,
  `gst_in_no` text NOT NULL,
  `term_con` longtext NOT NULL,
  `sgst` text NOT NULL,
  `cgst` text NOT NULL,
  `total` text NOT NULL,
  `grand_total` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Pending',
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_quotation_product`
--

CREATE TABLE `tbl_purchase_quotation_product` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `hsn_code` longtext NOT NULL,
  `rate` int(11) NOT NULL,
  `gst_rate` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `net_amount` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_purchase_quotation_product`
--

INSERT INTO `tbl_purchase_quotation_product` (`id`, `vendor_id`, `description`, `hsn_code`, `rate`, `gst_rate`, `quantity`, `net_amount`) VALUES
(1, 1, '1', '8481 ', 123, 12, 1, '123.00'),
(2, 2, '1', '8481 ', 123, 0, 1, '123.00'),
(4, 3, '1', '8481 ', 123, 0, 1, '123.00'),
(5, 4, '1', '8481 ', 123, 28, 1000, '123000.00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_quotation_product_black`
--

CREATE TABLE `tbl_purchase_quotation_product_black` (
  `id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `hsn_code` longtext NOT NULL,
  `rate` int(11) NOT NULL,
  `gst_rate` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `net_amount` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_role_permissions`
--

CREATE TABLE `tbl_role_permissions` (
  `id` bigint(20) NOT NULL,
  `role_id` bigint(20) NOT NULL,
  `is_main_menu` enum('Yes','No') NOT NULL DEFAULT 'No',
  `module_key` varchar(255) NOT NULL,
  `module_name` varchar(255) NOT NULL,
  `can_create` tinyint(1) NOT NULL DEFAULT 0,
  `can_read` tinyint(1) NOT NULL DEFAULT 0,
  `can_update` tinyint(1) NOT NULL DEFAULT 0,
  `can_delete` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_role_permissions`
--

INSERT INTO `tbl_role_permissions` (`id`, `role_id`, `is_main_menu`, `module_key`, `module_name`, `can_create`, `can_read`, `can_update`, `can_delete`) VALUES
(373, 9, 'Yes', 'dashboard', 'Dashboard', 1, 1, 1, 1),
(374, 9, 'No', 'dashboardsub', 'Dashboardsub', 1, 1, 1, 1),
(375, 9, 'Yes', 'company', 'Company', 1, 1, 1, 1),
(376, 9, 'Yes', 'clients', 'Client', 1, 1, 1, 1),
(377, 9, 'Yes', 'product', 'Product', 1, 1, 1, 1),
(378, 9, 'Yes', 'master', 'Master', 1, 1, 1, 1),
(379, 9, 'No', 'personname', 'Person Name', 1, 1, 1, 1),
(380, 9, 'No', 'vendor', 'Vendor', 1, 1, 1, 1),
(381, 9, 'Yes', 'purchase_mngt', 'Purchase Management', 1, 1, 1, 1),
(382, 9, 'No', 'purchase_quotation', 'Purchase Quotation', 1, 1, 1, 1),
(383, 9, 'No', 'purchaseorder', 'Purchase Order', 1, 1, 1, 1),
(384, 9, 'No', 'purchaseinvoice', 'Purchase Invoice', 1, 1, 1, 1),
(385, 9, 'Yes', 'sales_mngt', 'Sales Management', 1, 1, 1, 1),
(386, 9, 'No', 'sales_quotation', 'Quotation ', 1, 1, 1, 1),
(387, 9, 'No', 'salesorder', 'Invoice', 1, 1, 1, 1),
(388, 9, 'No', 'salesinvoice', 'Order', 1, 1, 1, 1),
(389, 9, 'Yes', 'manage_ladger', 'Create Ladger', 1, 1, 1, 1),
(390, 9, 'Yes', 'manage_purchase_debit_amount', 'Cash Voucher', 1, 1, 1, 1),
(391, 9, 'Yes', 'report', 'Report', 1, 1, 1, 1),
(392, 8, 'Yes', 'dashboard', 'Dashboard', 1, 1, 1, 1),
(393, 8, 'No', 'dashboardsub', 'Dashboardsub', 1, 1, 1, 1),
(394, 8, 'Yes', 'company', 'Company', 1, 1, 1, 1),
(395, 8, 'Yes', 'clients', 'Client', 1, 1, 1, 1),
(396, 8, 'Yes', 'product', 'Product', 1, 1, 1, 1),
(397, 8, 'Yes', 'master', 'Master', 1, 1, 1, 1),
(398, 8, 'No', 'personname', 'Person Name', 1, 1, 1, 1),
(399, 8, 'No', 'vendor', 'Vendor', 1, 1, 1, 1),
(400, 8, 'Yes', 'purchase_mngt', 'Purchase Management', 1, 1, 1, 1),
(401, 8, 'No', 'purchase_quotation', 'Purchase Quotation', 1, 1, 1, 1),
(402, 8, 'No', 'purchaseorder', 'Purchase Order', 1, 1, 1, 1),
(403, 8, 'No', 'purchaseinvoice', 'Purchase Invoice', 1, 1, 1, 1),
(404, 8, 'Yes', 'sales_mngt', 'Sales Management', 1, 1, 1, 1),
(405, 8, 'No', 'sales_quotation', 'Quotation ', 1, 1, 1, 1),
(406, 8, 'No', 'salesorder', 'Order', 1, 1, 1, 1),
(407, 8, 'No', 'salesinvoice', 'Invoice', 1, 1, 1, 1),
(408, 8, 'Yes', 'manage_ladger', 'Create Ladger', 1, 1, 1, 1),
(409, 8, 'Yes', 'manage_purchase_debit_amount', 'Cash Voucher', 1, 1, 1, 1),
(410, 8, 'Yes', 'report', 'Report', 1, 1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sales_invoice`
--

CREATE TABLE `tbl_sales_invoice` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `party_name` int(11) NOT NULL,
  `address` longtext NOT NULL,
  `invoice_no` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `rca_no` text NOT NULL,
  `state` longtext NOT NULL,
  `gst_in_no` text NOT NULL,
  `term_con` longtext NOT NULL,
  `sgst` text NOT NULL,
  `cgst` text NOT NULL,
  `total` text NOT NULL,
  `grand_total` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Pending',
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_sales_invoice`
--

INSERT INTO `tbl_sales_invoice` (`id`, `com_id`, `party_name`, `address`, `invoice_no`, `date`, `rca_no`, `state`, `gst_in_no`, `term_con`, `sgst`, `cgst`, `total`, `grand_total`, `status`, `last_update`) VALUES
(51, 1, 1, 'rajkot', 'IO-001', '2025-02-15', 'No', 'Gujarat', '', '', '₹0.00', '₹0.00', '₹3450.00', '3450', 'Pending', '2025-02-15 13:23:55');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sales_invoice_black`
--

CREATE TABLE `tbl_sales_invoice_black` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `parsion_id` int(11) NOT NULL,
  `party_name` int(11) NOT NULL,
  `address` longtext NOT NULL,
  `invoice_no` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `rca_no` text NOT NULL,
  `state` longtext NOT NULL,
  `gst_in_no` text NOT NULL,
  `term_con` longtext NOT NULL,
  `sgst` text NOT NULL,
  `cgst` text NOT NULL,
  `total` text NOT NULL,
  `grand_total` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Pending',
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sales_invoice_product`
--

CREATE TABLE `tbl_sales_invoice_product` (
  `id` int(11) NOT NULL,
  `party_name` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `hsn_code` longtext NOT NULL,
  `period_from` date DEFAULT NULL,
  `period_to` date DEFAULT NULL,
  `duration` bigint(20) DEFAULT NULL,
  `rate` int(11) NOT NULL,
  `gst_rate` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `net_amount` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_sales_invoice_product`
--

INSERT INTO `tbl_sales_invoice_product` (`id`, `party_name`, `description`, `hsn_code`, `period_from`, `period_to`, `duration`, `rate`, `gst_rate`, `quantity`, `net_amount`) VALUES
(66, 1, '1', '8481 ', '2025-02-21', '2025-02-27', 6, 345, 0, 10, '3450.00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sales_invoice_product_black`
--

CREATE TABLE `tbl_sales_invoice_product_black` (
  `id` int(11) NOT NULL,
  `party_name` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `hsn_code` longtext NOT NULL,
  `rate` int(11) NOT NULL,
  `gst_rate` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `net_amount` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sales_order_product`
--

CREATE TABLE `tbl_sales_order_product` (
  `id` int(11) NOT NULL,
  `party_name` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `hsn_code` longtext NOT NULL,
  `period_from` date DEFAULT NULL,
  `period_to` date DEFAULT NULL,
  `duration` bigint(20) DEFAULT NULL,
  `rate` int(11) NOT NULL,
  `gst_rate` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `net_amount` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sales_order_product_black`
--

CREATE TABLE `tbl_sales_order_product_black` (
  `id` int(11) NOT NULL,
  `party_name` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `hsn_code` longtext NOT NULL,
  `rate` int(11) NOT NULL,
  `gst_rate` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `net_amount` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sales_quotation`
--

CREATE TABLE `tbl_sales_quotation` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `parsion_id` int(11) NOT NULL,
  `party_name` longtext NOT NULL,
  `address` longtext NOT NULL,
  `quotation_no` text NOT NULL,
  `date` date NOT NULL,
  `rca_no` text NOT NULL,
  `state` longtext NOT NULL,
  `gst_in_no` text NOT NULL,
  `term_con` longtext NOT NULL,
  `sgst` text NOT NULL,
  `cgst` text NOT NULL,
  `total` text NOT NULL,
  `grand_total` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Pending',
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sales_quotation_black`
--

CREATE TABLE `tbl_sales_quotation_black` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `parsion_id` int(11) NOT NULL,
  `party_name` longtext NOT NULL,
  `address` longtext NOT NULL,
  `quotation_no` text NOT NULL,
  `date` date NOT NULL,
  `rca_no` text NOT NULL,
  `state` longtext NOT NULL,
  `gst_in_no` text NOT NULL,
  `term_con` longtext NOT NULL,
  `sgst` text NOT NULL,
  `cgst` text NOT NULL,
  `total` text NOT NULL,
  `grand_total` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Pending',
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sales_quotation_product`
--

CREATE TABLE `tbl_sales_quotation_product` (
  `id` int(11) NOT NULL,
  `party_name` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `hsn_code` longtext NOT NULL,
  `rate` int(11) NOT NULL,
  `gst_rate` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `net_amount` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sales_quotation_product_black`
--

CREATE TABLE `tbl_sales_quotation_product_black` (
  `id` int(11) NOT NULL,
  `party_name` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `hsn_code` longtext NOT NULL,
  `rate` int(11) NOT NULL,
  `gst_rate` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `net_amount` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sale_lasser`
--

CREATE TABLE `tbl_sale_lasser` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `party_id` text NOT NULL,
  `total_amount` text NOT NULL,
  `debit_amount` text NOT NULL,
  `pending_amount` text NOT NULL,
  `date` date NOT NULL,
  `type` text NOT NULL,
  `remark` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_sale_lasser`
--

INSERT INTO `tbl_sale_lasser` (`id`, `com_id`, `party_id`, `total_amount`, `debit_amount`, `pending_amount`, `date`, `type`, `remark`, `last_update`) VALUES
(1, 1, '1', '₹386.00', '₹386.00', '0', '2025-02-12', 'BANK', '[Payment Payable in prerack ]', '2025-02-12 10:13:24'),
(2, 1, '1', '₹3450.00', '₹3450.00', '0', '2025-02-12', 'BANK', '[Payment Payable in prerack ]', '2025-02-12 10:13:26'),
(3, 1, '1', '₹8948.00', '₹8948.00', '0', '2025-02-13', 'BANK', '[Payment Payable in prerack ]', '2025-02-13 13:19:00'),
(4, 1, '1', '₹345.00', '₹345.00', '0', '2025-02-13', 'BANK', '[Payment Payable in prerack ]', '2025-02-13 13:35:06'),
(5, 1, '1', '₹518.00', '₹518.00', '0', '2025-02-13', 'BANK', '[Payment Payable in prerack ]', '2025-02-13 13:39:28'),
(6, 1, '1', '4670', '4670', '0', '2025-02-14', 'BANK', '[Payment Payable in prerack ]', '2025-02-14 04:52:01'),
(7, 2, '2', '14071', '14071', '0', '2025-02-14', 'BANK', '[Payment Payable in prerack ]', '2025-02-14 04:52:21'),
(8, 1, '1', '4670', '4670', '0', '2025-02-14', 'BANK', '[Payment Payable in prerack ]', '2025-02-14 11:56:52'),
(9, 3, '0', '₹345.00', '₹345.00', '0', '2025-02-15', 'BANK', '[Payment Payable in prerack ]', '2025-02-15 10:32:43'),
(10, 1, '1', '690000', '690000', '0', '2025-02-15', 'BANK', '[Payment Payable in prerack ]', '2025-02-15 10:32:46');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sale_lasser_black`
--

CREATE TABLE `tbl_sale_lasser_black` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `party_id` text NOT NULL,
  `total_amount` text NOT NULL,
  `debit_amount` text NOT NULL,
  `pending_amount` text NOT NULL,
  `date` date NOT NULL,
  `type` text NOT NULL,
  `remark` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seales_order`
--

CREATE TABLE `tbl_seales_order` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `parsion_id` int(11) NOT NULL,
  `party_name` int(11) NOT NULL,
  `address` longtext NOT NULL,
  `order_no` text NOT NULL,
  `date` date NOT NULL,
  `period_from` date DEFAULT NULL,
  `period_to` date DEFAULT NULL,
  `duration` bigint(20) DEFAULT NULL,
  `rca_no` text NOT NULL,
  `state` longtext NOT NULL,
  `gst_in_no` text NOT NULL,
  `term_con` longtext NOT NULL,
  `sgst` text NOT NULL,
  `cgst` text NOT NULL,
  `total` text NOT NULL,
  `grand_total` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Pending',
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seales_order_black`
--

CREATE TABLE `tbl_seales_order_black` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `parsion_id` int(11) NOT NULL,
  `party_name` int(11) NOT NULL,
  `address` longtext NOT NULL,
  `order_no` text NOT NULL,
  `date` date NOT NULL,
  `rca_no` text NOT NULL,
  `state` longtext NOT NULL,
  `gst_in_no` text NOT NULL,
  `term_con` longtext NOT NULL,
  `sgst` text NOT NULL,
  `cgst` text NOT NULL,
  `total` text NOT NULL,
  `grand_total` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Pending',
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seals`
--

CREATE TABLE `tbl_seals` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `party_name` longtext NOT NULL,
  `address` longtext NOT NULL,
  `Invoic_no` text NOT NULL,
  `date` date NOT NULL,
  `rca_no` text NOT NULL,
  `state` longtext NOT NULL,
  `gst_in_no` text NOT NULL,
  `sgst` text NOT NULL,
  `cgst` text NOT NULL,
  `total` text NOT NULL,
  `grand_total` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Pending',
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seals_black`
--

CREATE TABLE `tbl_seals_black` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `party_name` longtext NOT NULL,
  `address` longtext NOT NULL,
  `Invoic_no` text NOT NULL,
  `date` date NOT NULL,
  `rca_no` text NOT NULL,
  `state` longtext NOT NULL,
  `gst_in_no` text NOT NULL,
  `sgst` text NOT NULL,
  `cgst` text NOT NULL,
  `total` text NOT NULL,
  `grand_total` text NOT NULL,
  `status` text NOT NULL DEFAULT 'Pending',
  `last_update` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seals_product`
--

CREATE TABLE `tbl_seals_product` (
  `id` int(11) NOT NULL,
  `party_id` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `gst_rate` varchar(255) NOT NULL,
  `hsn_code` longtext NOT NULL,
  `rate` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `net_amount` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_seals_product_black`
--

CREATE TABLE `tbl_seals_product_black` (
  `id` int(11) NOT NULL,
  `party_id` int(11) NOT NULL,
  `description` longtext NOT NULL,
  `gst_rate` varchar(255) NOT NULL,
  `hsn_code` longtext NOT NULL,
  `rate` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `net_amount` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user_roles`
--

CREATE TABLE `tbl_user_roles` (
  `id` bigint(20) NOT NULL,
  `role_name` varchar(255) NOT NULL,
  `role_description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user_roles`
--

INSERT INTO `tbl_user_roles` (`id`, `role_name`, `role_description`, `created_at`, `updated_at`) VALUES
(8, 'parth', NULL, '2025-02-17 17:54:45', '2025-02-17 17:54:45'),
(9, 'admin', NULL, '2025-02-18 15:59:15', '2025-02-18 15:59:15');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vendor`
--

CREATE TABLE `tbl_vendor` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `vendor` varchar(255) NOT NULL,
  `address` longtext NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_vendor`
--

INSERT INTO `tbl_vendor` (`id`, `com_id`, `vendor`, `address`, `mobile`, `email`, `status`, `last_update`) VALUES
(1, 1, 'dhruvi', 'rajkot', '1234567890', 'dhruvi2605@gmail.com', 'Active', '2025-02-12 10:19:33'),
(2, 0, 'riddhi', 'rajkot', '1245783690', 'khushu@gmail.com', 'Active', '2025-02-12 12:04:32'),
(3, 3, 'riddhi', 'rajkot', '52459347541', 'dhruvi2605@gmail.com', 'Active', '2025-02-14 09:59:29'),
(4, 3, 'dhruvi', 'rajkot', '1245789865', 'zeel@gmail.com', 'Active', '2025-02-14 10:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vendor_black`
--

CREATE TABLE `tbl_vendor_black` (
  `id` int(11) NOT NULL,
  `com_id` int(11) NOT NULL,
  `vendor` varchar(255) NOT NULL,
  `address` longtext NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_admin_black`
--
ALTER TABLE `tbl_admin_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_bank_details`
--
ALTER TABLE `tbl_bank_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_bank_details_black`
--
ALTER TABLE `tbl_bank_details_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_cash_voucher`
--
ALTER TABLE `tbl_cash_voucher`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_cash_voucher_black`
--
ALTER TABLE `tbl_cash_voucher_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_clients`
--
ALTER TABLE `tbl_clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_clients_black`
--
ALTER TABLE `tbl_clients_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_company`
--
ALTER TABLE `tbl_company`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_company_black`
--
ALTER TABLE `tbl_company_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_person_name`
--
ALTER TABLE `tbl_person_name`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_person_name_black`
--
ALTER TABLE `tbl_person_name_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_product_details`
--
ALTER TABLE `tbl_product_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_product_details_black`
--
ALTER TABLE `tbl_product_details_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purchase_invoice`
--
ALTER TABLE `tbl_purchase_invoice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purchase_invoice_black`
--
ALTER TABLE `tbl_purchase_invoice_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purchase_invoice_product`
--
ALTER TABLE `tbl_purchase_invoice_product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purchase_invoice_product_black`
--
ALTER TABLE `tbl_purchase_invoice_product_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purchase_lasser`
--
ALTER TABLE `tbl_purchase_lasser`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purchase_lasser_black`
--
ALTER TABLE `tbl_purchase_lasser_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purchase_order`
--
ALTER TABLE `tbl_purchase_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purchase_order_black`
--
ALTER TABLE `tbl_purchase_order_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purchase_order_product`
--
ALTER TABLE `tbl_purchase_order_product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purchase_order_product_black`
--
ALTER TABLE `tbl_purchase_order_product_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purchase_quotation`
--
ALTER TABLE `tbl_purchase_quotation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purchase_quotation_black`
--
ALTER TABLE `tbl_purchase_quotation_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purchase_quotation_product`
--
ALTER TABLE `tbl_purchase_quotation_product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_purchase_quotation_product_black`
--
ALTER TABLE `tbl_purchase_quotation_product_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_role_permissions`
--
ALTER TABLE `tbl_role_permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_sales_invoice`
--
ALTER TABLE `tbl_sales_invoice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_sales_invoice_black`
--
ALTER TABLE `tbl_sales_invoice_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_sales_invoice_product`
--
ALTER TABLE `tbl_sales_invoice_product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_sales_invoice_product_black`
--
ALTER TABLE `tbl_sales_invoice_product_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_sales_order_product`
--
ALTER TABLE `tbl_sales_order_product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_sales_order_product_black`
--
ALTER TABLE `tbl_sales_order_product_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_sales_quotation`
--
ALTER TABLE `tbl_sales_quotation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_sales_quotation_black`
--
ALTER TABLE `tbl_sales_quotation_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_sales_quotation_product`
--
ALTER TABLE `tbl_sales_quotation_product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_sales_quotation_product_black`
--
ALTER TABLE `tbl_sales_quotation_product_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_sale_lasser`
--
ALTER TABLE `tbl_sale_lasser`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_sale_lasser_black`
--
ALTER TABLE `tbl_sale_lasser_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_seales_order`
--
ALTER TABLE `tbl_seales_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_seales_order_black`
--
ALTER TABLE `tbl_seales_order_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_seals`
--
ALTER TABLE `tbl_seals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_seals_black`
--
ALTER TABLE `tbl_seals_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_seals_product`
--
ALTER TABLE `tbl_seals_product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_seals_product_black`
--
ALTER TABLE `tbl_seals_product_black`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_user_roles`
--
ALTER TABLE `tbl_user_roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_vendor`
--
ALTER TABLE `tbl_vendor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_vendor_black`
--
ALTER TABLE `tbl_vendor_black`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_admin_black`
--
ALTER TABLE `tbl_admin_black`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_bank_details`
--
ALTER TABLE `tbl_bank_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_bank_details_black`
--
ALTER TABLE `tbl_bank_details_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_cash_voucher`
--
ALTER TABLE `tbl_cash_voucher`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_cash_voucher_black`
--
ALTER TABLE `tbl_cash_voucher_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_clients`
--
ALTER TABLE `tbl_clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_clients_black`
--
ALTER TABLE `tbl_clients_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_company`
--
ALTER TABLE `tbl_company`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_company_black`
--
ALTER TABLE `tbl_company_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_person_name`
--
ALTER TABLE `tbl_person_name`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_person_name_black`
--
ALTER TABLE `tbl_person_name_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_product_details`
--
ALTER TABLE `tbl_product_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_product_details_black`
--
ALTER TABLE `tbl_product_details_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_purchase_invoice`
--
ALTER TABLE `tbl_purchase_invoice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_purchase_invoice_black`
--
ALTER TABLE `tbl_purchase_invoice_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_purchase_invoice_product`
--
ALTER TABLE `tbl_purchase_invoice_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_purchase_invoice_product_black`
--
ALTER TABLE `tbl_purchase_invoice_product_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_purchase_lasser`
--
ALTER TABLE `tbl_purchase_lasser`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_purchase_lasser_black`
--
ALTER TABLE `tbl_purchase_lasser_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_purchase_order`
--
ALTER TABLE `tbl_purchase_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_purchase_order_black`
--
ALTER TABLE `tbl_purchase_order_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_purchase_order_product`
--
ALTER TABLE `tbl_purchase_order_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_purchase_order_product_black`
--
ALTER TABLE `tbl_purchase_order_product_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_purchase_quotation`
--
ALTER TABLE `tbl_purchase_quotation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_purchase_quotation_black`
--
ALTER TABLE `tbl_purchase_quotation_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_purchase_quotation_product`
--
ALTER TABLE `tbl_purchase_quotation_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_purchase_quotation_product_black`
--
ALTER TABLE `tbl_purchase_quotation_product_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_role_permissions`
--
ALTER TABLE `tbl_role_permissions`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=411;

--
-- AUTO_INCREMENT for table `tbl_sales_invoice`
--
ALTER TABLE `tbl_sales_invoice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `tbl_sales_invoice_black`
--
ALTER TABLE `tbl_sales_invoice_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_sales_invoice_product`
--
ALTER TABLE `tbl_sales_invoice_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `tbl_sales_invoice_product_black`
--
ALTER TABLE `tbl_sales_invoice_product_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_sales_order_product`
--
ALTER TABLE `tbl_sales_order_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `tbl_sales_order_product_black`
--
ALTER TABLE `tbl_sales_order_product_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_sales_quotation`
--
ALTER TABLE `tbl_sales_quotation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `tbl_sales_quotation_black`
--
ALTER TABLE `tbl_sales_quotation_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_sales_quotation_product`
--
ALTER TABLE `tbl_sales_quotation_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `tbl_sales_quotation_product_black`
--
ALTER TABLE `tbl_sales_quotation_product_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_sale_lasser`
--
ALTER TABLE `tbl_sale_lasser`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_sale_lasser_black`
--
ALTER TABLE `tbl_sale_lasser_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_seales_order`
--
ALTER TABLE `tbl_seales_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `tbl_seales_order_black`
--
ALTER TABLE `tbl_seales_order_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_seals`
--
ALTER TABLE `tbl_seals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_seals_black`
--
ALTER TABLE `tbl_seals_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_seals_product`
--
ALTER TABLE `tbl_seals_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_seals_product_black`
--
ALTER TABLE `tbl_seals_product_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_user_roles`
--
ALTER TABLE `tbl_user_roles`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_vendor`
--
ALTER TABLE `tbl_vendor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_vendor_black`
--
ALTER TABLE `tbl_vendor_black`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
