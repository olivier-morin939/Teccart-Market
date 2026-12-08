document.addEventListener('DOMContentLoaded', function () {
    function setupToggle(buttonId, panelId, openLabel, closeLabel) {
        const button = document.getElementById(buttonId);
        const panel = document.getElementById(panelId);

        if (!button || !panel) {
            return;
        }

        function setOpen(open) {
            panel.hidden = !open;
            button.setAttribute('aria-expanded', String(open));
            button.textContent = open ? closeLabel : openLabel;
        }

        setOpen(panel.dataset.open === 'true');
        button.addEventListener('click', function () {
            setOpen(panel.hidden);
        });

        return setOpen;
    }

    setupToggle(
        'toggleFormulaireAjout',
        'formulaireAjout',
        'Ouvrir le formulaire +',
        'Fermer le formulaire -'
    );

    const editButton = document.getElementById('btnUpdateUserFields');
    const editForm = document.getElementById('formUpdateFields');
    const editFields = document.getElementById('userFields');
    const editActions = document.getElementById('userFieldsActions');

    if (editButton && editForm && editFields && editActions) {
        function setEditing(editing) {
            editFields.disabled = !editing;
            editActions.hidden = !editing;
            editButton.setAttribute('aria-expanded', String(editing));
            editButton.textContent = editing ? 'Annuler la modification' : 'Modifier vos informations';
        }

        setEditing(editForm.dataset.open === 'true');
        editButton.addEventListener('click', function () {
            setEditing(editFields.disabled);
        });

        editForm.addEventListener('reset', function () {
            setEditing(false);
        });
    }

    const setPasswordOpen = setupToggle(
        'btnUpdatePassword',
        'formUpdatePassword',
        'Modifier le mot de passe',
        'Fermer le formulaire'
    );
    const passwordForm = document.getElementById('formUpdatePassword');
    const cancelPasswordButton = document.getElementById('btnCancelPassword');

    if (setPasswordOpen && passwordForm && cancelPasswordButton) {
        cancelPasswordButton.addEventListener('click', function () {
            passwordForm.reset();
            setPasswordOpen(false);
        });
    }

    const setDeleteOpen = setupToggle(
        'btnDeleteAccount',
        'formDeleteAccount',
        'Zone de danger +',
        'Annuler la suppression'
    );
    const deleteForm = document.getElementById('formDeleteAccount');
    const cancelDeleteButton = document.getElementById('btnCancelDelete');

    if (setDeleteOpen && deleteForm && cancelDeleteButton) {
        cancelDeleteButton.addEventListener('click', function () {
            setDeleteOpen(false);
        });
    }
});
