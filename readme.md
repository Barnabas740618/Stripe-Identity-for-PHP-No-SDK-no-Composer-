# Stripe Identity – Pure PHP Example (No SDK, No Composer)

This repository contains a minimal, single‑file PHP implementation of **Stripe Identity** using only cURL.  
No Composer, no SDK, no frameworks — just clean, educational code.

## 🚀 Features

- Single PHP file (`identity.php`)
- No Composer, no Stripe SDK
- Pure cURL API calls
- Bootstrap UI
- Identity Verification Session creation
- Redirect to Stripe Identity flow
- Verification result callback
- Hardcoded demo user (easy to replace)

---

# 🇬🇧 English Description

This project demonstrates how to integrate **Stripe Identity** using pure PHP.  
It is ideal for learning, debugging, or showcasing a minimal implementation.

### How it works

1. User clicks “Start Verification”
2. PHP creates a Verification Session via cURL
3. User is redirected to Stripe’s verification page
4. Stripe returns to the callback URL
5. PHP fetches the verification result and displays it

---

# 🇭🇺 Magyar Leírás

Ez a projekt bemutatja, hogyan lehet a **Stripe Identity** szolgáltatást tiszta PHP‑ban használni.  
Nincs Composer, nincs SDK, csak egyetlen PHP fájl és cURL.

### Működés

1. A felhasználó rákattint a “Start Verification” gombra  
2. A PHP létrehoz egy Verification Session‑t cURL‑lel  
3. A Stripe oldalára irányítja a felhasználót  
4. A Stripe visszatér a callback URL‑re  
5. A PHP lekéri és megjeleníti az eredményt  

---

## 📦 File Structure
