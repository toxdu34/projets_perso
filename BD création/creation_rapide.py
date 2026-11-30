#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Fri Feb 21 17:09:53 2025

@author: scott
"""

#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Fri Feb 21 16:07:39 2025

@author: scott
"""

import sqlite3

def creer_table1( cursor):
    a,b="mais","TEXT NOT NULL"
    cursor.execute(f"""CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        {a} {b},
        age INT NOT NULL)""")
    
    
def creer_table2( cursor):
    cursor.execute("""CREATE TABLE IF NOT EXISTS amis (
        id INTEGER PRIMARY KEY AUTOINCREMENT ,
        id_users INT NOT NULL,
        friends TEXT NOT NULL,
        FOREIGN KEY (id_users) REFERENCES users(id))""")

def creation_rapide3(cursor):
    cursor.execute("""CREATE TABLE IF NOT EXISTS A (
        id INT,
        name TXT,
        FOREIGN KEY (id_B) REFERENCE users(id))""")
    
def verifier(cursor):
    requete="""insert into amis (id_users,friends) values (2, "SCOTT")"""
    cursor.execute(requete)
    
    requete="""select friends from amis where id_users=(select id from users where name='Maries')"""
    cursor.execute(requete)
    res=cursor.fetchall()
    print(res)
    
    
    


###################################################################
def final():

    fichier ="/home/scott/Documents/projets info/BD création/creation_rapide6.sqlite"
    connection=sqlite3.connect(fichier)
    cursor = connection.cursor()
    
    creation_rapide3(cursor)
    connection.commit()
    
    connection.close()
    
    
    
final()