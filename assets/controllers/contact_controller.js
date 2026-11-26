import { Controller } from "@hotwired/stimulus"

export default class extends Controller {
    //Attribue les valeurs du traitement a la modale de maniere dynamique
    //Si le bouton n'a pas de data-id -> création, champs vides
    open(event) {
        //Retrait des message d'erreur précédent si il y en a
        const errorDivs = document.querySelectorAll('.invalid-feedback')
        errorDivs.forEach(div => div.remove())
        const errorStyle = document.querySelectorAll('.is-invalid')
        errorStyle.forEach(style => style.classList.remove('is-invalid'))

        const data = event.currentTarget.dataset

        //remplissage des champs (les id sont ceux générés par symfony)
        document.getElementById('contact_id').value = data.id ?? ''
        document.getElementById('contact_lastname').value = data.lastname ?? ''
        document.getElementById('contact_speciality').value = data.speciality ?? ''
        document.getElementById('contact_email').value = data.email ?? ''
        document.getElementById('contact_phone').value = data.phone ?? ''
    }

    //Prépare la modale de suppression avec le bon traitement
    confirmDelete(event) {
        const data = event.currentTarget.dataset
        //l'url de suppression contient l'id du traitement
        document.getElementById('deleteContactForm').action = data.url
        document.getElementById('deleteContactName').textContent = data.lastname
    }
}
