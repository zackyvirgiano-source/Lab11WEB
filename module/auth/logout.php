<?php

// Menghapus session lalu kembali ke halaman login
Auth::logout();

// Session sudah dihancurkan, jadi mulai session baru untuk pesan flash
session_start();
session_regenerate_id(true);
Auth::setFlash("Anda telah logout.");

Auth::redirect("auth/login");
