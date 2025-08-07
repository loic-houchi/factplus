drop database if exists factplusbd;

create database if not exists factplusbd character set utf8;
use factplusbd;
# -----------------------------------------------------------------------------
#       table : user
# -----------------------------------------------------------------------------

create table if not exists user
 (
   iduser integer  not null auto_increment  ,
   nom varchar(128) null  ,
   telephone varchar(128) null  ,
   adresse text null  ,
   username varchar(128) null  ,
   password varchar(128) null  ,
   role varchar(128) null
   , primary key (iduser) 
 ) 
 comment = "";

# -----------------------------------------------------------------------------
#       table : commande
# -----------------------------------------------------------------------------

create table if not exists commande
 (
   idcommande integer  not null auto_increment  ,
   idarticle integer  not null  ,
   iduser integer not null  ,
   reference varchar(128) null  ,
   qte varchar(128) null  ,
   montant real  null  ,
   statut varchar(128) null  ,
   jour date null  
   , primary key (idcommande) 
 ) 
 comment = "";

# -----------------------------------------------------------------------------
#       table : article
# -----------------------------------------------------------------------------

create table if not exists article
 (
   idarticle integer  not null auto_increment  ,
   intitule varchar(128) null  ,
   pu real  null  ,
   stock integer  null  
   , primary key (idarticle) 
 ) 
 comment = "";


# -----------------------------------------------------------------------------
#       creation des references de table
# -----------------------------------------------------------------------------


alter table commande 
  add foreign key fk_commande_article (idarticle)
      references article (idarticle) ;


alter table commande 
  add foreign key fk_commande_user (iduser)
      references user (iduser) ;



-- requette d'insertion

insert into user(nom,telephone,adresse,username, password,role)
  values("FactPlus", "697038744", "INSAM BAF ","admin","admin","Admin"),
   ("Elisabeth", "697038744", "INSAM BAF ","service","service","Service"),
  ("TAMO", "697038744", "INSAM BAF ","client","client","Client");




  insert into article(intitule,pu,stock)
    values("TECNO CAMON 20",150000,50),
     ("Pochette téléphone",1000,30),
     ("Glass",500,100),
     ("Ecouteur sans fils",3000,50);


