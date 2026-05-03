<?php

function isLoggedIn()
{
    return session()->get('isLoggedIn') ? true : false;
}

function isAdmin()
{
    return session()->get('user_role') == 'admin' ? true : false;
}

function getCurrentUser()
{
    return [
        'id' => session()->get('user_id'),
        'name' => session()->get('user_name'),
        'email' => session()->get('user_email'),
        'role' => session()->get('user_role')
    ];
}