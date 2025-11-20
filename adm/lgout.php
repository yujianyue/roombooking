<?php
/**
 * 管理员退出登录
 * 相对路径: adm/lgout.php
 * 作者: 15058593138@qq.com
 */

session_start();
session_destroy();
header('Location: admin.php?do=login');
exit;
?>