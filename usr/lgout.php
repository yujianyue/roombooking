<?php
/**
 * 用户退出登录
 * 相对路径: usr/lgout.php
 * 作者: 15058593138@qq.com
 */

session_start();
session_destroy();
header('Location: index.php?do=login');
exit;
?>