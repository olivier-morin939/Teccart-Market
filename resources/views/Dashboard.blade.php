@extends('layouts.app')

@section('title', $title ?? 'Tableau de bord')

@section('page-class', 'page-dashboard')

@section('content')
    <h1>Tableau de bord</h1>

    @if(session('success'))
        <p class="notice notice-success" role="status">{{ session('success') }}</p>
    @endif
    @if(session('error'))
        <p class="notice notice-error" role="alert">{{ session('error') }}</p>
    @endif

    <div class="dashboard-layout">
        <section class="profile-card" aria-labelledby="profile-name">
            <span class="profile-initials" aria-hidden="true">{{ mb_substr($user->fname, 0, 1) }}{{ mb_substr($user->lname, 0, 1) }}</span>
            <h2 id="profile-name">{{ $user->fname }} {{ $user->lname }}</h2>
            @if($userRole->name == 'user')
                <p class="profile-role">Étudiant</p>
            @elseif($userRole->name == 'admin')
                <p class="profile-role">Administrateur</p>
            @endif
            <dl>
                <dt>Adresse courriel</dt>
                <dd>{{ $user->email }}</dd>
                <dt>Date d’inscription</dt>
                <dd><time datetime="{{ $user->created_at->toDateString() }}">{{ $user->created_at->format('d/m/Y') }}</time></dd>
            </dl>
        </section>

        <section class="dashboard-panel" aria-labelledby="profile-fields-heading">
            <h2 id="profile-fields-heading">Informations personnelles</h2>
            <button id="btnUpdateUserFields" type="button" aria-controls="formUpdateFields" aria-expanded="false">
                Modifier vos informations
            </button>
            <form
                id="formUpdateFields"
                action="{{ route('dashboard.updateFields') }}"
                method="POST"
                data-open="{{ $errors->hasAny(['fname', 'lname', 'email']) ? 'true' : 'false' }}"
            >
                @csrf
                @method('PUT')
                <fieldset id="userFields" disabled>
                    <div class="form-field field-fname">
                        <label for="fname">Prénom</label>
                        <input id="fname" @error('fname') aria-invalid="true" aria-describedby="fname-error" @enderror type="text" name="fname" value="{{ old('fname', $user->fname) }}" required>
                        @error('fname')
                            <p class="field-error" id="fname-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-field field-lname">
                        <label for="lname">Nom</label>
                        <input id="lname" @error('lname') aria-invalid="true" aria-describedby="lname-error" @enderror type="text" name="lname" value="{{ old('lname', $user->lname) }}" required>
                        @error('lname')
                            <p class="field-error" id="lname-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-field field-email">
                        <label for="email">Adresse courriel</label>
                        <input id="email" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror type="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <p class="field-error" id="email-error">{{ $message }}</p>
                        @enderror
                    </div>
                </fieldset>

                <div id="userFieldsActions" class="form-actions" hidden>
                    <button type="reset">Annuler</button>
                    <button type="submit">Enregistrer les modifications</button>
                </div>
            </form>
        </section>

        <section class="dashboard-panel" aria-labelledby="password-heading">
            <h2 id="password-heading">Sécurité</h2>
            <button id="btnUpdatePassword" type="button" aria-controls="formUpdatePassword" aria-expanded="false">
                Modifier le mot de passe
            </button>

            <form
                id="formUpdatePassword"
                action="{{ route('dashboard.updatePassword') }}"
                method="POST"
                data-open="{{ $errors->hasAny(['password', 'password_confirmation', 'old_password']) ? 'true' : 'false' }}"
            >
                @csrf
                @method('PUT')
                <div class="form-field field-password">
                    <label for="password">Nouveau mot de passe</label>
                    <input id="password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror type="password" name="password" autocomplete="new-password" required>
                    @error('password')
                        <p class="field-error" id="password-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field field-password_confirmation">
                    <label for="password_confirmation">Confirmer le mot de passe</label>
                    <input id="password_confirmation" @error('password_confirmation') aria-invalid="true" aria-describedby="password_confirmation-error" @enderror type="password" name="password_confirmation" autocomplete="new-password" required>
                    @error('password_confirmation')
                        <p class="field-error" id="password_confirmation-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field field-old_password">
                    <label for="old_password">Mot de passe actuel</label>
                    <input id="old_password" @error('old_password') aria-invalid="true" aria-describedby="old_password-error" @enderror type="password" name="old_password" autocomplete="current-password" required>
                    @error('old_password')
                        <p class="field-error" id="old_password-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-actions">
                    <button id="btnCancelPassword" type="button">Annuler</button>
                    <button type="submit">Enregistrer le mot de passe</button>
                </div>
            </form>
        </section>

        <section class="dashboard-panel dashboard-danger" aria-labelledby="delete-account-heading">
            <h2 id="delete-account-heading">Suppression du compte</h2>
            <button id="btnDeleteAccount" type="button" aria-controls="formDeleteAccount" aria-expanded="false">
                Zone de danger +
            </button>
            <form
                id="formDeleteAccount"
                action="{{ route('dashboard.delete') }}"
                method="POST"
                data-open="false"
            >
                @csrf
                @method('DELETE')
                <p>Cette action est définitive. Voulez-vous vraiment supprimer votre compte?</p>
                <div class="form-actions">
                    <button id="btnCancelDelete" type="button">Garder mon compte</button>
                    <button type="submit">Supprimer mon compte</button>
                </div>
            </form>
        </section>
    </div>
@endsection
