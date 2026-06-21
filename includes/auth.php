<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* SECURE SESSION */
function secureSession() {
    if (!isset($_SESSION['initiated'])) {
        session_regenerate_id(true);
        $_SESSION['initiated'] = true;
    }
}

/* NICE ACCESS DENIED UI */
function denyAccess() {
    include __DIR__ . '/header.php';

    echo '
    <div class="flex items-center justify-center min-h-[70vh]">
        <div class="bg-white p-8 rounded-xl shadow text-center">
            <h2 class="text-2xl font-bold text-red-500 mb-2">Access Restricted</h2>
            <p class="text-gray-600 mb-4">You don’t have permission to view this page.</p>
            <a href="/coliveconnect/" class="text-blue-600 underline">Go Home</a>
        </div>
    </div>';

    include __DIR__ . '/footer.php';
    exit;
}

/* LOGIN CHECK */
function checkLogin() {
    secureSession();

    if (!isset($_SESSION['user_id'])) {
        header("Location: /coliveconnect/auth/login.php");
        exit;
    }
}

/* ROLE CHECK */
function requireRole($role) {
    checkLogin();

    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        denyAccess();
    }
}

/* MULTI ROLE */
function requireAnyRole($roles = []) {
    checkLogin();

    if (!in_array($_SESSION['role'], $roles)) {
        denyAccess();
    }
}

/* HELPERS */
function isAdmin() {
    return ($_SESSION['role'] ?? '') === 'admin';
}

function isOwner() {
    return ($_SESSION['role'] ?? '') === 'owner';
}

function isUser() {
    return ($_SESSION['role'] ?? '') === 'customer';
}