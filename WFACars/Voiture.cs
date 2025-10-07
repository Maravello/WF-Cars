using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Threading.Tasks;

namespace WFACars
{
    class Voiture
    {
        protected int idVoiture { get; private set; }
        protected string carName { get; private set; }
        protected string status { get; private set; }
        protected string modele { get; private set; }
        protected string creator { get; private set; }

        public Voiture(int id , string nom,string modeles, string statuss, string createur)
        {
            this.idVoiture = id;
            this.carName = nom;
            this.status = statuss;
            this.creator = createur;
            this.modele = modeles;

        }

        public virtual string   CarInformation()
        {
            string chaine = "";
            chaine = "Votre voiture: " + carName +". De modèle: "+ modele + " a été créer par : " + creator + ". La voiture est actuellement: " + status;

            return chaine;
        }
    }
}
