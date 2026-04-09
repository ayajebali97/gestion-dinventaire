# Explication des vues Blade (`*.blade.php`)

Ce document décrit **uniquement** les fichiers Blade du dossier `resources/views/` : rôle, utilisation dans l’application, et rappel des **directives Blade** courantes.

---

## 1. Directives Blade (`@`) — rappel

Les fichiers `.blade.php` sont compilés en PHP par Laravel. Les directives commencent par `@`.

| Directive | Rôle |
|-----------|------|
| `@extends('layouts.nom')` | La vue **hérite** d’un layout parent : le contenu des `@section` remplit les `@yield` du layout. |
| `@section('nom')` … `@endsection` | Définit un **bloc de contenu** nommé (titre, contenu principal, etc.). |
| `@yield('nom')` | Dans le layout : **emplacement** où le `@section` du même nom sera injecté. |
| `@hasSection('nom')` … `@endif` | Affiche un morceau de layout seulement si la vue enfant a défini cette section. |
| `@include('chemin.vue')` | **Inclut** une autre vue (partiel, formulaire réutilisable). |
| `@csrf` | Génère un champ caché **token CSRF** pour les formulaires `POST` (sécurité). |
| `@method('PUT')` / `@method('DELETE')` | Simule une méthode HTTP avec un formulaire `POST` (REST en HTML). |
| `@if` / `@elseif` / `@else` / `@endif` | Conditions. |
| `@foreach` / `@endforeach` | Boucle sur une collection. |
| `@forelse` / `@empty` / `@endforelse` | Boucle avec cas **liste vide**. |
| `@auth` / `@guest` / `@endauth` | Contenu visible seulement si utilisateur connecté / non connecté. |
| `@error('champ')` … `@enderror` | Affiche les erreurs de validation pour un champ. |
| `@vite([...])` | Injecte les **assets** (CSS/JS) compilés par Vite. |
| `{{ $var }}` | Affiche une variable **échappée** (protection XSS). |
| `{!! $html !!}` | Affiche du HTML **non échappé** (à utiliser avec prudence). |
| `@php` … `@endphp` | Bloc PHP inline dans la vue. |
| `@selected($condition)` | Sur `<option>` : ajoute `selected` si la condition est vraie (Laravel 9+). |

**Composants Blade** (syntaxe `<x-...>`) :  
- `<x-nom-composant />` ou `<x-nom>...</x-nom>` inclut un fichier `resources/views/components/nom.blade.php` (ou une classe PHP).  
- `<x-slot name="header">` envoie un bloc nommé au composant (équivalent d’une section pour le layout).  
- `@props(['clé' => défaut])` dans un composant : déclare les **attributs** passés depuis l’extérieur.

---

## 2. Layouts (`resources/views/layouts/`)

### `layouts/saas.blade.php`

- **Rôle :** **Layout principal** de l’application inventaire (utilisateur connecté).
- **Utilisation :** Toutes les pages métier utilisent `@extends('layouts.saas')` avec `@section('content')`, `@section('page_header')`, etc. Le composant `<x-app-layout>` (profil) pointe aussi vers ce layout via `App\View\Components\AppLayout`.
- **Contenu typique :** `<head>` avec `@vite`, inclusion de `components/sidebar`, `components/navbar`, `@include('components.flash')`, `@yield('content')` ou `{{ $slot }}` pour Breeze, pied de page.

### `layouts/guest.blade.php`

- **Rôle :** Layout **pages publiques** (connexion, inscription, mot de passe oublié).
- **Utilisation :** Utilisé par le composant `<x-guest-layout>` sur les vues `auth/*`.
- **Contenu typique :** `@vite`, logo (`x-application-logo`), zone `{{ $slot }}` pour le formulaire.

---

## 3. Pages métier (inventaire)

Ces vues sont rendues par les contrôleurs `App\Http\Controllers\Web\*` pour les utilisateurs **authentifiés** (middleware `auth`).

| Fichier | Rôle | Contrôleur / route (logique) |
|---------|------|--------------------------------|
| `dashboard.blade.php` | Tableau de bord : indicateurs, alertes stock, derniers mouvements. | `DashboardController@index` → `route('dashboard')` |
| `products/index.blade.php` | Liste paginée des produits + actions modifier / supprimer. | `ProductController@index` → `admin.products.index` |
| `products/create.blade.php` | Formulaire **création** produit. | `ProductController@create` |
| `products/edit.blade.php` | Formulaire **modification** produit. | `ProductController@edit` |
| `products/_form.blade.php` | **Partiel** champs produit (réutilisé par create/edit). | `@include` depuis create / edit |
| `categories/index.blade.php` | Liste des catégories. | `CategoryController@index` |
| `categories/create.blade.php` | Création catégorie. | `CategoryController@create` |
| `categories/edit.blade.php` | Édition catégorie. | `CategoryController@edit` |
| `suppliers/index.blade.php` | Liste des fournisseurs. | `SupplierController@index` |
| `suppliers/create.blade.php` | Création fournisseur. | `SupplierController@create` |
| `suppliers/edit.blade.php` | Édition fournisseur. | `SupplierController@edit` |
| `stocks/index.blade.php` | Vue **niveaux de stock** (quantités, seuils, statuts). | `StockLevelController@index` → `admin.stocks.index` |
| `stock-movements/index.blade.php` | Historique des mouvements de stock. | `StockMovementController@index` |
| `stock-movements/create.blade.php` | Formulaire **nouveau mouvement** (entrée / sortie). | `StockMovementController@create` |
| `reports/index.blade.php` | Page **rapports** (agrégats, alertes, par catégorie). | `ReportController@index` |

**Directives typiques :** `@extends`, `@section`, `@foreach`, `@forelse`, `@csrf`, `@method('DELETE')`, `route()`, `{{ }}`, `@include('products._form')`.

---

## 4. Authentification (`resources/views/auth/`)

Utilisées par **Laravel Breeze** et les routes dans `routes/auth.php`. Syntaxe `<x-guest-layout>` + composants `<x-input-label>`, `<x-text-input>`, etc.

| Fichier | Rôle |
|---------|------|
| `login.blade.php` | Formulaire de **connexion** + lien mot de passe oublié + lien inscription. |
| `register.blade.php` | Formulaire **inscription**. |
| `forgot-password.blade.php` | Demande de **lien** de réinitialisation par e-mail. |
| `reset-password.blade.php` | Définition d’un **nouveau mot de passe** (avec token). |
| `verify-email.blade.php` | Invitation à **vérifier l’e-mail** (si vérification activée). |
| `confirm-password.blade.php` | Confirmation du mot de passe pour actions sensibles. |

**Directives typiques :** `@csrf`, `route()`, `old()`, `{{ __('...') }}` pour traductions Breeze.

---

## 5. Profil utilisateur (`resources/views/profile/`)

| Fichier | Rôle |
|---------|------|
| `profile/edit.blade.php` | Page profil : utilise `<x-app-layout>` et `<x-slot name="header">`, inclut les trois partiels ci-dessous. |
| `profile/partials/update-profile-information-form.blade.php` | Formulaire **nom / e-mail**. |
| `profile/partials/update-password-form.blade.php` | Formulaire **changement de mot de passe**. |
| `profile/partials/delete-user-form.blade.php` | Formulaire **suppression du compte**. |

**Utilisation :** `ProfileController` → routes `profile.edit`, etc.  
**Directives typiques :** `@include`, `@method('PATCH')`, `@method('DELETE')`, `@csrf`.

---

## 6. Composants réutilisables (`resources/views/components/`)

### Composants « application » (inventaire / shell)

| Fichier | Rôle |
|---------|------|
| `sidebar.blade.php` | **Menu latéral** (liens Dashboard, Produits, Stocks, …) + déconnexion. Inclus par `layouts/saas.blade.php`. |
| `navbar.blade.php` | **Barre du haut** : date, alertes stock, menu utilisateur. Inclus par `layouts/saas.blade.php`. |
| `flash.blade.php` | Messages **succès / erreur** session et liste d’erreurs de validation. Inclus par `layouts/saas.blade.php`. |
| `application-logo.blade.php` | **Logo** de l’app (`logo.png` ou `logo.svg` dans `public/`). Utilisé par `guest.blade.php` et cohérent avec la charte. |

### Composants Breeze / formulaires (utilisés surtout sur `auth` et `profile`)

| Fichier | Rôle |
|---------|------|
| `primary-button.blade.php` | Bouton principal (soumettre formulaire). |
| `secondary-button.blade.php` | Bouton secondaire. |
| `danger-button.blade.php` | Bouton d’action destructive. |
| `text-input.blade.php` | Champ `<input>` stylé. |
| `input-label.blade.php` | Libellé de champ. |
| `input-error.blade.php` | Affichage des messages d’erreur pour un champ. |
| `auth-session-status.blade.php` | Message flash de statut (ex. lien envoi e-mail). |
| `dropdown.blade.php` | Menu déroulant (Alpine.js). |
| `dropdown-link.blade.php` | Lien à l’intérieur d’un dropdown. |
| `modal.blade.php` | Fenêtre modale. |
| `nav-link.blade.php` | Lien de navigation (état actif). |
| `responsive-nav-link.blade.php` | Lien nav version mobile. |

Ces petits composants évitent de dupliquer les classes Tailwind et homogénéisent les formulaires.

---

## 7. Fichiers Blade hors `resources/views/` (projet Laravel)

Laravel et les packages peuvent publier d’autres vues (ex. **pagination** dans `vendor/laravel/framework/...`, e-mails). Ce README se limite aux **43 fichiers** sous `resources/views/` listés ci-dessus pour l’application **Gestion Inventaire**.

---

## 8. Récapitulatif du flux

1. **Invité** : `auth/login.blade.php` (etc.) → `layouts/guest.blade.php` via `<x-guest-layout>`.
2. **Connecté (inventaire)** : vues `@extends('layouts.saas')` → sections `content` / `page_header` remplissent le layout.
3. **Profil** : `profile/edit.blade.php` → `<x-app-layout>` → même `layouts/saas.blade.php` avec contenu passé en `$slot`.

Pour la liste exacte et à jour des fichiers sur disque :

```bash
# Windows PowerShell
Get-ChildItem -Path resources\views -Recurse -Filter *.blade.php | Select-Object FullName
```

---

*Document généré pour décrire la structure des vues Blade du projet.*
