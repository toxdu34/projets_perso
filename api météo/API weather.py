#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Created on Fri Feb  7 14:32:13 2025

@author: scott
"""
from datetime import datetime, timedelta
import requests
import numpy as np
from datetime import datetime
import os
from gtts import gTTS
import pygame
import csv

def temps_actuel(VILLE,API_KEY):
    url = f'http://api.openweathermap.org/data/2.5/weather?q={VILLE}&appid={API_KEY}&lang=fr&units=metric'
    reponse = requests.get(url)
       
    # Vérifier si la requête a réussi
    if reponse.status_code == 200:
        # Convertir la réponse en JSON
        donnees = reponse.json()
        #print(donnees)
        
        # Extraire les informations pertinentes
        temperature = donnees['main']['temp']
        conditions = donnees['weather'][0]['description']
        
    else:
        print(f"Erreur: {reponse.status_code} - {reponse.json().get('message', 'Problème avec la requête')}")
    return round(temperature,1),conditions

def get_daily_temperature(VILLE, API_KEY, liste_heures):
    url = f"http://api.openweathermap.org/data/2.5/forecast?q={VILLE}&appid={API_KEY}&units=metric&lang=fr"
    response = requests.get(url)
    data = response.json()

    if response.status_code == 200:
        temperature_max=-1000
        temperature_min=1000
        liste_meteo=[]
        liste_temperature=[]
        heure_max, heure_min = "", ""  # Initialize with default values
        for forecast in data['list']:
            date_time = forecast['dt_txt']
            if date_time in liste_heures :
                heure=date_time[11:19]
                temperature = forecast['main']['temp']
                liste_temperature.append(temperature)
                if temperature>temperature_max:
                    temperature_max=temperature
                    heure_max=heure
                if temperature<temperature_min:
                    temperature_min=temperature
                    heure_min=heure
                weather_description = forecast['weather'][0]['description']
                liste_meteo.append(weather_description)
    else:
        print(f"Erreur: {data['message']}")
    temp_moyenne=round(np.mean(liste_temperature),1)
    return round(temp_moyenne,1), round(temperature_max,1), heure_max, round(temperature_min,1), heure_min,liste_meteo

def precautions_a_prendre(liste,datej):
    nouvelle_ligne=[]
    final=[]
    p,ne,nu="","",""
    for elt in liste: 
        if "pluie" in elt and p=="":
            p="x"
            P1="Pensez à prendre un parapluie"
            final.append(P1)
        if "neige" in elt and ne=="":
            ne="x"
            P2='Attention sur la route et couvrez-vous bien !'
            final.append(P2)
        if "nuage" in elt or "couvert" in elt and nu=="": 

            nu="x"
    final.append('Bonne journée !')
    
    nouvelle_ligne=([datej,nu,p,ne])
    return final, nouvelle_ligne
    
def text_to_speech(text, nom_mp3):
    # Convertir le texte en parole
    tts = gTTS(text=text, lang='fr')  # 'fr' pour le français
    mp3_filename = f"{nom_mp3}.mp3"
    tts.save(mp3_filename)


def son_mp3(fichier):
    # Utilise l'intention Android pour lancer le lecteur par défaut
    # ou une méthode propre à Pydroid pour lire le son
    try:
        import os
        os.system(f"termux-media-player play {fichier}") # Si via terminal
    except:
        print("Lecture audio : Assurez-vous d'avoir un lecteur média installé.")


    
###########################################################################

VILLE = "Palaiseau"
API_KEY = 'e41f73413d2632e6ddf8f51f0e4fac4c'
heures=" 09:00:00"," 12:00:00"," 15:00:00"," 18:00:00"

date_precise=str(datetime.now())        # heure précise au millième
today=date_precise[0:10]             #juste date jour
heure_actuelle=date_precise[11:13]  # heure arrondie à l'heure


nom_mp3=date_precise                # mp3 

date_maintenant = datetime.now()
today = date_maintenant.strftime("%Y-%m-%d")
heure_actuelle = date_maintenant.hour

if heure_actuelle < 18:
    date_prevision = today
    jour = "Dans le temps restant de la journée"
else: 
    # Calcul propre du lendemain
    demain = date_maintenant + timedelta(days=1)
    date_prevision = demain.strftime("%Y-%m-%d")
    jour = "demain"
    
print(date_prevision)

liste_heures=[date_prevision+heures[i] for i in range(len(heures))]

temps_actuel=temps_actuel(VILLE, API_KEY)
tj =get_daily_temperature(VILLE, API_KEY, liste_heures)
precaution,nouvelle_ligne=precautions_a_prendre(tj[5],date_prevision)

text=f"""Bonjour, il fait actuellemment{temps_actuel[0]}°C et il fait {temps_actuel[1]}.
{jour}, il fera en moyenne {tj[0]}°
avec une température maximale de {tj[1]}° à {tj[2]} et une température minimale de {tj[3]}° à {tj[4]}.
Le temps sera globalement {tj[5]}. {precaution}"""

print(text)
#rajouter_ligne(date_prevision)
text_to_speech(text,nom_mp3)   #génère le mp3
fichier=(f"{nom_mp3}.mp3")
son_mp3(fichier)    #le dit à voix haute

os.remove(fichier)  #supprime le fichier mp3 du dossier



