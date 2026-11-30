#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Fri Feb 21 16:07:39 2025

@author: scott
"""

import sqlite3

def creer_table(donnees_table, cursor, connection):
    cursor.execute(donnees_table)
    connection.commit()
    
def rajouter_table(cursor,connection):
        nom_table=input("Créer une table. \n Nom table : ")
        while nom_table!="":
            print(nom_table)
            
            final="CREATE TABLE IF NOT EXISTS "
            final+=nom_table
            res=rajouter_attributs(cursor,final)
            autoincr=res[1]
    
            creer_table(res[0][0], cursor,connection)
            
            
            print(f"\n################### \n La table {nom_table} a bien été créée. \n################# ")
            rajouter_elements(cursor, nom_table, connection,autoincr)
            nom_table=input("Tant vous voulez creer une table, insérer le nom. Sinon faites entrée. \n Nom de la table :  ")
           
        return res
       
def rajouter_attributs(cursor,final):
    donnees_table=[]
    final+=" ("
    id_autoincremnet=input("Pour commencer, voulez-vous ajouter une colonne id comme clef primaire en autoincrément ? \n (o/n)")
    autoincr=False
    if id_autoincremnet=='o':
        autoincr=True
        final+="id INTEGER PRIMARY KEY AUTOINCREMENT,"
    encore=" "
    while encore!="": 
        unique=input("Donnez le nom de la colonne : ")
        encore=unique
        if encore!="":
            type_choisi=input("Quel type ? (entier, décimal, texte, date : ")
            types=["entier", " INTEGER", "décimal"," REAL","texte"," TEXT","date"," NUMERIC"]
            while type_choisi not in types:
                type_choisi=input("Mettez exactement un des mots dans la liste : entier, décimal, texte, date : ")
            i=0
            while type_choisi!=types[i]:
                i+=1
            unique+=types[i+1]
            
        final+=unique+","

    final=final[:-1]
    print("\n \n     Passons maintenant aux jointures entre tables.")  
    unique=input("Donnez le nom de la colonne de cette table,  le nom table à joindre , de la clonne de cette 2eme table, séparés par des virgules : ")    
    
    while unique!="":
        unique=unique.split(",")
        el1, t2, el2=unique
        unique=f"FOREIGN KEY ({el1}) REFERENCES {t2}({el2})"
        final+=unique+","
        unique=input("Donnez le nom de la colonne de cette table,  le nom table à joindre , de la clonne de cette 2eme table, séparés par des virgules : ")
       
    final=final[:-1]
    final+=")"
    print(final)
    donnees_table.append(final)
    return (donnees_table,autoincr)
    
def rajouter_elements(cursor,nom_table,connection,autoincr):
    
    print("\n\nVoici les éléments de la table : ")
    elem_table=""
    cursor.execute(f"PRAGMA table_info({nom_table})")
    res=cursor.fetchall()
    for elt in res : 
        elem_table+=elt[1]+", "
    elem_table=elem_table[:len(elem_table)-2]
    if autoincr==True:
        elem_table=elem_table[4:]
    print(elem_table)
    
    rajouter=input("Voulez-vous rajouter des éléments ? Si oui mettez les différents éléments séparés par une virgule. Si rien pour un d'eux, mettre 2 virgules. Mettre les chaines de caractères entre appostrophes.")
    while rajouter!="": 
        
        cursor.execute(f"insert into {nom_table} ({elem_table}) values ({rajouter})")
        connection.commit()
        print("###Rajouté !###")
        rajouter=input("Voulez-vous rajouter des éléments ? ")

        
###################################################################
def final():
    
    nom_fichier=input("Quelle BD? Si existe déjà, rentrer le nom, sinon mettre un nouveau : ")
    print("Pour toutes les informations, tant que vous voulez rajouter, faites le, sinon faites juste entrée.")
    if nom_fichier!="":
        fichier= f"/home/scott/Documents/projets info/BD création/{nom_fichier}.sqlite"
        
    else: 
        fichier ="/home/scott/Documents/projets info/BD création/test_longgggg7.sqlite"
    
    connection=sqlite3.connect(fichier)
    cursor = connection.cursor()
    
    
    rajouter_table(cursor, connection)      

    
    connection.close()

    
final()