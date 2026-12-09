<?php

function hasRole($roles)
{
    if (!isset($_SESSION['fonction'])) {
        return false;
    }

    return in_array($_SESSION['fonction'], $roles);
}

function protectPage($roles)
{
    if (!isset($_SESSION['fonction']) || !in_array($_SESSION['fonction'], $roles)) {

        header("Location: index?error=Accès refusé");
        exit();
    }
}
function hasRoleBtn($roles)
{
    if (!isset($_SESSION['fonction'])) {
        return false;
    }

    return in_array($_SESSION['fonction'], $roles);
}