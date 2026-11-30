from math import *
import matplotlib.pyplot as plt
print("L\'expresion des sinusoides est de la forme a*sin(2*pi*x/T)+b*cos(2*pi*x/T)")
nb=int(input("nb ?"))
a=[]
b=[]
T=[]

"""
ex
3
3
0.01
1
1
0.005
2
2
0.003
"""

for i in range(1,nb+1):
    ai,bi,Ti="a"*i,"b"*i,"T"*i
    a.append(float(input(ai)))
    b.append(float(input(bi)))
    T.append(float(input(Ti)))
    


X=[0.0001*i for i in range((500))]
Y=[]
for x in X:
    y=0
    for i in range(nb):
        y+=a[i]*sin(2*pi*x/T[i])+b[i]*cos(2*pi*x/T[i])
    Y.append(y)

plt.plot(X,Y)
plt.show()