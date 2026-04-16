/*==============================================================*/
/* Nom de SGBD :  MySQL 5.0                                     */
/* Date de cr�ation :  16/04/2026 10:48:33                      */
/*==============================================================*/
CREATE DATABASE IF NOT EXISTS `si_and_poo` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `si_and_poo`;

drop table if exists CLIENTS;

drop table if exists COMMANDES;

drop table if exists CONTENIR;

drop table if exists PRODUITS;

/*==============================================================*/
/* Table : CLIENTS                                              */
/*==============================================================*/
create table CLIENTS
(
   ID_CLIENTS           int AUTO_INCREMENT not null,
   NOM                  char(255),
   PRENOM               char(255),
   TELEPHONE            char(255),
   primary key (ID_CLIENTS)
);

/*==============================================================*/
/* Table : COMMANDES                                            */
/*==============================================================*/
create table COMMANDES
(
   ID_COMMANDE          int AUTO_INCREMENT not null,
   ID_CLIENTS           int not null,
   DATE_COMMANDE        date,
   ADRESSE_LIVRAISON    char(255),
   primary key (ID_COMMANDE)
);

/*==============================================================*/
/* Table : CONTENIR                                             */
/*==============================================================*/
create table CONTENIR
(
   CODE                 int not null,
   ID_COMMANDE          int not null,
   QUANTITE             int,
   primary key (CODE, ID_COMMANDE)
);

/*==============================================================*/
/* Table : PRODUITS                                             */
/*==============================================================*/
create table PRODUITS
(
   CODE                 int AUTO_INCREMENT not null,
   LIBELLE              char(255),
   PRIX_UNITAIRE        int,
   primary key (CODE)
);

alter table COMMANDES add constraint FK_EFFECTUER foreign key (ID_CLIENTS)
      references CLIENTS (ID_CLIENTS) on delete restrict on update restrict;

alter table CONTENIR add constraint FK_CONTENIR foreign key (ID_COMMANDE)
      references COMMANDES (ID_COMMANDE) on delete restrict on update restrict;

alter table CONTENIR add constraint FK_CONTENIR2 foreign key (CODE)
      references PRODUITS (CODE) on delete restrict on update restrict;

