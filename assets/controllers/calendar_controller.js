import { Controller } from "@hotwired/stimulus"

export default class extends Controller {
    //Affichage bouton supprimer du formulaire seulement si il est possible de supprimer
    toggleDeleteButton(hasMood) {
        const deleteButton = document.getElementById('mood_delete')
        if (hasMood === '1') {
            deleteButton.classList.remove('d-none')
        } else {
            deleteButton.classList.add('d-none')
        }
    }

    //Attribue les valeurs des humeurs a la modale de maniere dynamique
    open(event) {
        //Retrait des message d'erreur précédent si il y en a
        const errorDivs = document.querySelectorAll('.invalid-feedback')
        errorDivs.forEach(div => div.remove())
        const errorStyle = document.querySelectorAll('.is-invalid')
        errorStyle.forEach(style => style.classList.remove('is-invalid'))

        //remplissage champ date si pré éxistant
        const date = event.currentTarget.dataset.date
        const dateInput = document.getElementById('mood_day')//l'id est celui généré par symfony
        dateInput.value = date
        //Affichage alert dans la modale si le jour est futur a aujourdhui
        const today = new Date().toLocaleDateString('fr-CA')
        if (event.currentTarget.dataset.date > today) {
            document.getElementById('mood_submit').classList.add('d-none')
            document.getElementById('futurDayAlert').classList.remove('d-none')
        } else {
            document.getElementById('mood_submit').classList.remove('d-none')
            document.getElementById('futurDayAlert').classList.add('d-none')
        }

        //remplissage champ valeur si pré éxistant
        const value = event.currentTarget.dataset.value
        const valueInput = document.getElementById('mood_value')
        valueInput.value = value
        //Affichage dynamique chiffré du champ valeur à l'ouverture
        document.getElementById('mood-value-display').textContent = valueInput.value

        //Coloration texte selecteur range avec la couleur de l'humeur
        document.getElementById('mood-value-display').classList = 'fs-5 textMood' + valueInput.value

        //remplissage champ commentaire si pré éxistant
        const comment = event.currentTarget.dataset.comment
        const commentInput = document.getElementById('mood_comment')
        commentInput.value = comment

        //Affichage dynamique bouton supprimer
        this.toggleDeleteButton(event.currentTarget.dataset.hasMood)
        this.characterLeft()

    }
    //Pour le champ range de moodForm Value
    showValue(event) {
        //Affichage dynamique chiffré du champ valeur a la modification
        document.getElementById('mood-value-display').textContent = event.currentTarget.value
        //Coloration texte selecteur range avec la couleur de l'humeur
        document.getElementById('mood-value-display').classList = 'fs-5 textMood' + event.currentTarget.value
    }

    //Affichage caractères restant pour le champ commentaires
    characterLeft() {
        const textArea = document.getElementById('mood_comment');
        const charCount = document.getElementById('characterCount');
        // Nombre maximum de caractères autorisés
        const maxLength = textArea.getAttribute('maxlength');
        // Nombre de caractères actuellement saisis
        const currentLength = textArea.value.length;
        // Calcul des caractères restants
        const remaining = maxLength - currentLength;
        charCount.textContent = remaining + ' caractères restants';

    }
}
