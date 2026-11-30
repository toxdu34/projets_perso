import numpy as np
import matplotlib.pyplot as plt

def carre(y,z,i,j):
    carre=0
    for i in range(len(y)):
        carre+=(y[i]-z[i])**2
    return carre
#print(carre(x,y,z))

def minimize():
    a=np.linspace(0.5,3, 400)
    b=np.linspace(-0.5,0.5, 400)
    maxi,aopt,bopt=1000,0,0
    
    for i in range(len(a)):
        for j in range(len(b)):
            
            x=[1,2,3,4,5,6,7,8]
            y=[1.5*elt+0.3 for elt in x]
            z=[a[i]*elt+b[j] for elt in x]
            calcul=carre(y,z,i,j)
            
            if calcul<maxi:
                maxi=calcul
                aopt,bopt=a[i],b[j]
    return([float(aopt),float(bopt)])

aopt,bopt=minimize()[0], minimize()[1]
print(aopt,bopt)

x=[1,2,3,4,5,6,7,8]
y=[1.5*elt+0.3 for elt in x]
z=[elt for elt in x]
t=[aopt*elt+bopt for elt in x]

plt.subplot(2,1,1)
plt.plot(x,y,"ob")
plt.plot(x,z,"black")
plt.title("Droite y=x")

plt.subplot(2,1,2)
plt.plot(x,y,"ob")
plt.plot(x,t,"red")
plt.title("droite minimisée")

