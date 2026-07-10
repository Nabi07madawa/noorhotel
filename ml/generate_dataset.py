import pandas as pd
import numpy as np

np.random.seed(42)
n = 1000

room_types  = np.random.choice([0, 1, 2], n, p=[0.5, 0.3, 0.2])  # 0=standard, 1=deluxe, 2=suite
guests      = np.random.randint(1, 5, n)
duration    = np.random.randint(1, 14, n)
month       = np.random.randint(1, 13, n)
price_base  = {0: 80, 1: 150, 2: 300}
total_price = np.array([price_base[r] * duration[i] + np.random.randint(-20, 50)
                        for i, r in enumerate(room_types)])

# Logique d'annulation réaliste
cancel_prob = (
    0.1
    + 0.15 * (duration > 7)
    + 0.10 * np.isin(month, [7, 8])
    + 0.10 * (room_types == 2)
    + 0.05 * (guests == 1)
)
cancelled = (np.random.rand(n) < cancel_prob).astype(int)

df = pd.DataFrame({
    'guests':          guests,
    'total_price':     total_price,
    'room_type':       room_types,
    'duration_nights': duration,
    'month':           month,
    'cancelled':       cancelled
})

df.to_csv('dataset.csv', index=False)
print(f"Dataset généré : {n} réservations, {cancelled.sum()} annulations ({cancelled.mean()*100:.1f}%)")
