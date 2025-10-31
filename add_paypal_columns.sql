-- Adicionar campos PayPal à tabela pedidos
-- Execute no phpMyAdmin: http://localhost/phpmyadmin

ALTER TABLE `pedidos` 
ADD COLUMN `paypal_transaction_id` VARCHAR(100) DEFAULT NULL AFTER `status`;

ALTER TABLE `pedidos` 
ADD COLUMN `paypal_payer_id` VARCHAR(100) DEFAULT NULL AFTER `paypal_transaction_id`;

ALTER TABLE `pedidos` 
ADD INDEX `idx_paypal_transaction` (`paypal_transaction_id`);
