import { Controller } from "@hotwired/stimulus"

export default class extends Controller {
    //Prépare la modale de confirmation avec les infos du bouton cliqué
    //utilisé pour refuser/révoquer (patient) et supprimer (soignant)
    open(event) {
        const data = event.currentTarget.dataset

        //l'url contient l'id de l'accès
        document.getElementById('confirmForm').action = data.url
        //le token change pour chaque accès
        document.getElementById('confirmToken').value = data.token
        document.getElementById('confirmMessage').textContent = data.message
        document.getElementById('confirmSubmit').textContent = data.label
    }
}
