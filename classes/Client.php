<?php
class client{
    private string $id_client;
    private string $nom;
    private string $prenom;
    private string $tele;
    private ?string $email;
    private ?string $ville;
    private ?string $date_permis;
    private ?string $source;
    private ?string $remarque;

    public function  __construct(string $id_client,string $nom,string $prenom,string $tele,?string $email = null,?string $ville = null,?string $date_permis = null,?string $source = null,?string $remarque = null){

        if (strlen($nom) < 2 || strlen($nom) > 40)  {
        throw new Exception('Le nom doit contenir entre 2 et 40 caractères');                }
        if (strlen($prenom) < 2 || strlen($prenom) > 40) {
        throw new Exception('Le prénom doit contenir entre 2 et 40 caractères');
        }

        if(!preg_match('/^06[0-9]{8}$/',$tele)){
        throw new Exception('Le téléphone doit contenir 10 chiffres et commencer par 06');        }
        
        if ($email != '' && $email !== null) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Email invalide');
        }
    } 

        $this->id_client = $id_client;
        $this->nom = $nom ;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->tele = $tele;
        $this->ville = $ville;
        $this->date_permis = $date_permis;
        $this->source = $source;
        $this->remarque = $remarque;
    }

        public function nomComplet(){
            return $this->prenom.' '. $this->nom;
        }
    
        public function getIdClient() {
        return $this->id_client;
        }
        public function getNom(){
            return $this->nom;
        }
        public function getPrenom(){
            return $this->prenom;
        }
        public function getEmail(){
            return $this->email;
        }
        public function getTele(){
            return $this->tele;
        }
        public function getVille(){
            return $this->ville;
        }
        public function getDatePermis(){
            return $this->date_permis;
            }
        public function getSource(){
            return $this->source;
        }
        public function getRemarque(){
            return $this->remarque;
        }
}

?>