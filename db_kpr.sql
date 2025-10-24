/*
 Navicat Premium Data Transfer

 Source Server         : mysql
 Source Server Type    : MySQL
 Source Server Version : 50624
 Source Host           : localhost:3306
 Source Schema         : db_kpr

 Target Server Type    : MySQL
 Target Server Version : 50624
 File Encoding         : 65001

 Date: 19/09/2022 16:29:15
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for tbl_alternatif
-- ----------------------------
DROP TABLE IF EXISTS `tbl_alternatif`;
CREATE TABLE `tbl_alternatif`  (
  `no_id` varchar(11) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nama` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `k1` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `k2` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `k3` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `k4` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `k5` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `k6` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tbl_alternatif
-- ----------------------------
INSERT INTO `tbl_alternatif` VALUES ('A1', 'Rumah_A1', '5', '4', '3', '1', '4', '3');
INSERT INTO `tbl_alternatif` VALUES ('A2', 'Rumah_A2', '4', '5', '5', '1', '4', '3');
INSERT INTO `tbl_alternatif` VALUES ('A3', 'Rumah_A3', '2', '3', '3', '1', '3', '4');
INSERT INTO `tbl_alternatif` VALUES ('A4', 'Rumah_A4', '7', '5', '4', '1', '3', '4');
INSERT INTO `tbl_alternatif` VALUES ('A5', 'Rumah_A5', '4', '1', '2', '3', '2', '2');
INSERT INTO `tbl_alternatif` VALUES ('A6', 'Rumah_A6', '7', '2', '2', '1', '4', '2');
INSERT INTO `tbl_alternatif` VALUES ('A7', 'Rumah_A7', '5', '4', '2', '3', '3', '3');
INSERT INTO `tbl_alternatif` VALUES ('A8', 'Rumah_A8', '1', '1', '2', '1', '2', '2');
INSERT INTO `tbl_alternatif` VALUES ('A9', 'Rumah_A9', '5', '5', '2', '2', '4', '4');
INSERT INTO `tbl_alternatif` VALUES ('A10', 'Rumah_A10', '3', '1', '4', '2', '4', '3');

-- ----------------------------
-- Table structure for tbl_prediksi
-- ----------------------------
DROP TABLE IF EXISTS `tbl_prediksi`;
CREATE TABLE `tbl_prediksi`  (
  `no_id` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `nama_lokasi` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `nilai_rangking` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tbl_prediksi
-- ----------------------------
INSERT INTO `tbl_prediksi` VALUES ('A1', 'Rumah_A1', '1.4454397707459');
INSERT INTO `tbl_prediksi` VALUES ('A2', 'Rumah_A2', '1.5826037864403');
INSERT INTO `tbl_prediksi` VALUES ('A3', 'Rumah_A3', '1.1650492961226');
INSERT INTO `tbl_prediksi` VALUES ('A4', 'Rumah_A4', '1.6510306540012');
INSERT INTO `tbl_prediksi` VALUES ('A5', 'Rumah_A5', '1.4309690811053');
INSERT INTO `tbl_prediksi` VALUES ('A6', 'Rumah_A6', '1.3279278723987');
INSERT INTO `tbl_prediksi` VALUES ('A7', 'Rumah_A7', '1.7467964389428');
INSERT INTO `tbl_prediksi` VALUES ('A8', 'Rumah_A8', '0.92018765062488');
INSERT INTO `tbl_prediksi` VALUES ('A9', 'Rumah_A9', '1.5539004856773');
INSERT INTO `tbl_prediksi` VALUES ('A10', 'Rumah_A10', '1.214194884395');

-- ----------------------------
-- Table structure for tbl_rangking
-- ----------------------------
DROP TABLE IF EXISTS `tbl_rangking`;
CREATE TABLE `tbl_rangking`  (
  `no_id` varchar(11) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nama_lokasi` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `nilai_rangking` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`no_id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tbl_rangking
-- ----------------------------
INSERT INTO `tbl_rangking` VALUES ('A1', 'Rumah_A1', '0.10296548528194');
INSERT INTO `tbl_rangking` VALUES ('A10', 'Rumah_A10', '0.08649282248133');
INSERT INTO `tbl_rangking` VALUES ('A2', 'Rumah_A2', '0.1127363243892');
INSERT INTO `tbl_rangking` VALUES ('A3', 'Rumah_A3', '0.082991950671692');
INSERT INTO `tbl_rangking` VALUES ('A4', 'Rumah_A4', '0.11761069256927');
INSERT INTO `tbl_rangking` VALUES ('A5', 'Rumah_A5', '0.10193466987796');
INSERT INTO `tbl_rangking` VALUES ('A6', 'Rumah_A6', '0.094594559087292');
INSERT INTO `tbl_rangking` VALUES ('A7', 'Rumah_A7', '0.12443254064588');
INSERT INTO `tbl_rangking` VALUES ('A8', 'Rumah_A8', '0.0655493019596');
INSERT INTO `tbl_rangking` VALUES ('A9', 'Rumah_A9', '0.11069165303584');

-- ----------------------------
-- Table structure for tbl_rangkingsaw
-- ----------------------------
DROP TABLE IF EXISTS `tbl_rangkingsaw`;
CREATE TABLE `tbl_rangkingsaw`  (
  `no_id` varchar(11) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nama` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `nilai` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`no_id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tbl_rangkingsaw
-- ----------------------------
INSERT INTO `tbl_rangkingsaw` VALUES ('P0001', 'Rumah_A1', '0.65466666666667');
INSERT INTO `tbl_rangkingsaw` VALUES ('P00010', 'Rumah_A10', '0.488');
INSERT INTO `tbl_rangkingsaw` VALUES ('P0002', 'Rumah_A2', '0.76666666666667');
INSERT INTO `tbl_rangkingsaw` VALUES ('P0003', 'Rumah_A3', '0.656');
INSERT INTO `tbl_rangkingsaw` VALUES ('P0004', 'Rumah_A4', '0.71085714285714');
INSERT INTO `tbl_rangkingsaw` VALUES ('P0005', 'Rumah_A5', '0.49066666666667');
INSERT INTO `tbl_rangkingsaw` VALUES ('P0006', 'Rumah_A6', '0.58685714285714');
INSERT INTO `tbl_rangkingsaw` VALUES ('P0007', 'Rumah_A7', '0.50933333333333');
INSERT INTO `tbl_rangkingsaw` VALUES ('P0008', 'Rumah_A8', '0.744');
INSERT INTO `tbl_rangkingsaw` VALUES ('P0009', 'Rumah_A9', '0.536');

-- ----------------------------
-- Table structure for tbl_user
-- ----------------------------
DROP TABLE IF EXISTS `tbl_user`;
CREATE TABLE `tbl_user`  (
  `username` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `password` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`username`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Compact;

-- ----------------------------
-- Records of tbl_user
-- ----------------------------
INSERT INTO `tbl_user` VALUES ('', NULL);
INSERT INTO `tbl_user` VALUES ('admin', 'admin');

SET FOREIGN_KEY_CHECKS = 1;
