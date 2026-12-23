import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        this.element.addEventListener('chartjs:pre-connect', this._onPreConnect);
    }

    disconnect() {
        this.element.removeEventListener('chartjs:pre-connect', this._onPreConnect);
    }

    // avant la création du graph
    _onPreConnect(event) {
        //option pour griser les pointillé de la lineChart si une donnée dans le mois n'est pas remplie
        //Obligé de passer par du js car chartJs a besoin d'une fonction pour faire sa 
        event.detail.config.data.datasets[0].segment = {
            borderColor: (ctx) => (ctx.p0.skip || ctx.p1.skip) ? 'rgb(180, 180, 180)' : undefined,
            borderDash: (ctx) => (ctx.p0.skip || ctx.p1.skip) ? [6, 6] : undefined,
        };

        //points plus gros pour les jours avec un commentaire
        const dataset = event.detail.config.data.datasets[0]
        dataset.pointRadius = (ctx) => dataset.comments[ctx.dataIndex] ? 6 : 3

        //ajoute le commentaire du jour sous la valeur dans le tooltip
        event.detail.config.options.plugins = event.detail.config.options.plugins ?? {};
        event.detail.config.options.plugins.tooltip = {
            callbacks: {
                //pour rajouter un label au commentaire si il y en a un, sinon rien
                afterLabel: (context) => {
                    const comment = context.dataset.comments[context.dataIndex]
                    return comment ? 'Commentaire : ' + comment : ''
                },
            },
        };
    }
}
