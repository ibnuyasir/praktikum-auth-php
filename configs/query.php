<?php
function select_all(string $table_name): string {
    return "SELECT * FROM `" . $table_name . "`";
}
function select_where(string $table_name, string $ident): string {
    return "SELECT * FROM `" . $table_name . "` WHERE " . $ident . "= ? LIMIT 1";
}
function insert_user(string $table_name, string $ident): string {
    return "INSERT INTO `" . $table_name . "` " . $ident . "VALUES (?, ?)";
}