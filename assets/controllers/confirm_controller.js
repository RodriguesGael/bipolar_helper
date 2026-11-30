import { Controller } from "@hotwired/stimulus"
//Modale de confirmation pour les accés refuser côté patient et supprimer 
//côté soignant
//utilisé dans la vue patient parametre/index
//et vue soignant patientlist/index
export default class extends Controller {
    open(event) {
        //recupère les attribut data-* dans la const data
        const data = event.currentTarget.dataset

        //l'url contient l'id de l'accès
        document.getElementById('confirmForm').action = data.url
        //récupère le token csrf du champ caché
        document.getElementById('confirmToken').value = data.token
        //message de confirmation 'dr dupont sera supprimé'
        document.getElementById('confirmMessage').textContent = data.message
        document.getElementById('confirmSubmit').textContent = data.label
    }
}
