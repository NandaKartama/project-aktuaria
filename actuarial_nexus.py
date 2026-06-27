import streamlit as st
import pandas as pd
import numpy as np
import plotly.graph_objects as go
import plotly.express as px
from datetime import datetime, timedelta
import math
import json

# ==================== KONFIGURASI HALAMAN ====================
st.set_page_config(
    page_title="Actuarial Nexus | Ultra Premium Actuarial Intelligence Platform",
    page_icon="📊",
    layout="wide",
    initial_sidebar_state="expanded"
)

# ==================== FUNGSI AKTUARIA ====================
def hitung_mu_dari_usia(usia):
    """Menghitung force of mortality menggunakan model Gompertz"""
    return 0.0005 * math.exp(0.085 * usia)

def hitung_survival(mu, t):
    """Menghitung probabilitas survival S(t) = e^(-μt)"""
    return math.exp(-mu * t) * 100

def hitung_harapan_hidup(mu):
    """Menghitung life expectancy e_x = 1/μ"""
    return 1 / mu

def hitung_premi_berjangka(usia, n, manfaat, i):
    """Menghitung premi asuransi berjangka diskrit"""
    mu = hitung_mu_dari_usia(usia)
    v = 1 / (1 + i/100)
    A = 0
    for k in range(n):
        A += pow(v, k+1) * (1 - math.exp(-mu)) * math.exp(-mu * k)
    return manfaat * A

def hitung_kontinyu(usia, manfaat, i):
    """Menghitung premi kontinyu seumur hidup"""
    mu = hitung_mu_dari_usia(usia)
    delta = math.log(1 + i/100)
    return manfaat * (mu / (delta + mu))

def hitung_endowment_murni(usia, n, manfaat, i):
    """Menghitung endowment murni"""
    mu = hitung_mu_dari_usia(usia)
    v_n = pow(1/(1 + i/100), n)
    npx = math.exp(-mu * n)
    return manfaat * v_n * npx

def hitung_premi_total(mu, usia, premi_tahunan):
    """Menghitung total premi selama 10 tahun"""
    if not premi_tahunan or premi_tahunan == 0:
        if usia <= 35:
            premi_tahunan = 500000
        elif usia <= 50:
            premi_tahunan = 1800000
        else:
            premi_tahunan = 5500000
    pv_anuitas = 0
    for t in range(10):
        pv_anuitas += math.exp(-mu * t)
    return premi_tahunan * pv_anuitas

def tentukan_risk(survival_percent):
    """Menentukan level risiko berdasarkan survival"""
    if survival_percent >= 85:
        return "Low"
    elif survival_percent >= 60:
        return "Medium"
    return "High"

# ==================== INISIALISASI DATA ====================
def init_data():
    """Inisialisasi data default"""
    data_list = [
        {"id": 1, "nama": "Usia 30", "usia": 30, "mu": 0.006404, "premi_tahunan": 500000},
        {"id": 2, "nama": "Usia 45", "usia": 45, "mu": 0.022916, "premi_tahunan": 1800000},
        {"id": 3, "nama": "Usia 60", "usia": 60, "mu": 0.082011, "premi_tahunan": 5500000}
    ]
    for item in data_list:
        item["survival10"] = hitung_survival(item["mu"], 10)
        item["premi_total"] = hitung_premi_total(item["mu"], item["usia"], item["premi_tahunan"])
        item["risk"] = tentukan_risk(item["survival10"])
    return data_list

def init_transactions():
    """Inisialisasi data transaksi default"""
    today = datetime.now().strftime("%Y-%m-%d")
    return [
        {"id": 1, "date": today, "description": "Gaji Bulanan", "type": "income", "category": "Umum", "amount": 5000000},
        {"id": 2, "date": today, "description": "Makan Siang", "type": "expense", "category": "Makanan", "amount": 50000},
        {"id": 3, "date": today, "description": "Transportasi", "type": "expense", "category": "Transportasi", "amount": 30000},
        {"id": 4, "date": today, "description": "Bonus Project", "type": "income", "category": "Umum", "amount": 1000000}
    ]

def init_investments():
    """Inisialisasi data investasi default"""
    today = datetime.now().strftime("%Y-%m-%d")
    return [
        {"id": 1, "name": "Reksadana Syariah", "type": "Reksadana", "amount": 5000000, "date": today},
        {"id": 2, "name": "Saham BBCA", "type": "Saham", "amount": 3000000, "date": today},
        {"id": 3, "name": "Emas Batangan", "type": "Emas", "amount": 2000000, "date": today},
        {"id": 4, "name": "Obligasi Negara", "type": "Obligasi", "amount": 4000000, "date": today}
    ]

# ==================== SESSION STATE ====================
if "data_list" not in st.session_state:
    st.session_state.data_list = init_data()
    st.session_state.next_id = 4

if "transactions" not in st.session_state:
    st.session_state.transactions = init_transactions()
    st.session_state.next_trans_id = 5

if "investments" not in st.session_state:
    st.session_state.investments = init_investments()
    st.session_state.next_invest_id = 5

if "current_calc_type" not in st.session_state:
    st.session_state.current_calc_type = "survival"

# ==================== SIDEBAR ====================
with st.sidebar:
    st.markdown("""
    <div style="text-align: center; padding: 20px 0;">
        <h1 style="background: linear-gradient(135deg, #FFD700, #FFB800); 
                   -webkit-background-clip: text; 
                   -webkit-text-fill-color: transparent;
                   font-size: 1.8rem;">
            ACTUARIAL<br>NEXUS
        </h1>
        <p style="color: #6b7280; font-size: 0.7rem; letter-spacing: 2px;">ULTRA PREMIUM • AI POWERED</p>
    </div>
    """, unsafe_allow_html=True)
    
    st.markdown("---")
    
    menu = st.radio(
        "Navigation",
        ["Dashboard", "Simulation", "Survival (P9)", "Premium (P10)", "Continuous (P11)", "Data Lab", "Keuangan & Investasi"],
        index=0,
        format_func=lambda x: f"📊 {x}" if x == "Dashboard" else 
                            f"🎯 {x}" if x == "Simulation" else
                            f"📈 {x}" if x == "Survival (P9)" else
                            f"💰 {x}" if x == "Premium (P10)" else
                            f"🌊 {x}" if x == "Continuous (P11)" else
                            f"📊 {x}" if x == "Data Lab" else
                            f"💳 {x}"
    )

# ==================== DASHBOARD ====================
if menu == "Dashboard":
    st.markdown("""
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="background: linear-gradient(135deg, #fff, #FFD700); 
                   -webkit-background-clip: text; 
                   -webkit-text-fill-color: transparent;">
            Dashboard
        </h2>
        <span style="font-family: monospace; color: #6b7280;">{}</span>
    </div>
    """.format(datetime.now().strftime("%d %B %Y, %H:%M:%S")), unsafe_allow_html=True)
    
    # Stats Cards
    mu40 = hitung_mu_dari_usia(40)
    surv40 = hitung_survival(mu40, 10)
    ex40 = hitung_harapan_hidup(mu40)
    prem40 = hitung_premi_berjangka(40, 10, 100000000, 6)
    
    col1, col2, col3, col4 = st.columns(4)
    with col1:
        st.metric("Gompertz μ at Age 40", f"{mu40:.6f}", "Force of Mortality")
    with col2:
        st.metric("Survival 10y (Age 40)", f"{surv40:.2f}%", "ₜpₓ")
    with col3:
        st.metric("Life Expectancy eₓ", f"{ex40:.1f}", "years remaining")
    with col4:
        st.metric("Premium (Rp 100jt)", f"Rp {prem40:,.0f}", "Term 10 years")
    
    # Charts
    col1, col2 = st.columns(2)
    
    with col1:
        st.subheader("📈 Survival Curve | S(t) = e⁻ᵘᵗ (Gompertz)")
        ages = list(range(20, 91))
        surv_data = [hitung_survival(hitung_mu_dari_usia(a), 10) for a in ages]
        
        fig = go.Figure()
        fig.add_trace(go.Scatter(
            x=ages, y=surv_data,
            mode='lines',
            name='Survival 10 years',
            line=dict(color='#FFD700', width=3),
            fill='tozeroy',
            fillcolor='rgba(255,215,0,0.1)'
        ))
        fig.update_layout(
            template='plotly_dark',
            xaxis_title='Age',
            yaxis_title='Survival Probability (%)',
            height=350,
            margin=dict(l=0, r=0, t=0, b=0)
        )
        st.plotly_chart(fig, use_container_width=True)
    
    with col2:
        st.subheader("📊 Premium by Age (Gompertz μ)")
        ages_prem = list(range(20, 71))
        prem_data = [hitung_premi_berjangka(a, 10, 100000000, 6) for a in ages_prem]
        
        fig = go.Figure()
        fig.add_trace(go.Bar(
            x=ages_prem, y=prem_data,
            name='Premium',
            marker_color='#FFD700',
            marker_line_color='#FFB800',
            marker_line_width=1
        ))
        fig.update_layout(
            template='plotly_dark',
            xaxis_title='Age',
            yaxis_title='Premium (Rp)',
            height=350,
            margin=dict(l=0, r=0, t=0, b=0)
        )
        st.plotly_chart(fig, use_container_width=True)

# ==================== SIMULATION ====================
elif menu == "Simulation":
    st.markdown("""
    <h2 style="background: linear-gradient(135deg, #fff, #FFD700); 
               -webkit-background-clip: text; 
               -webkit-text-fill-color: transparent;">
        🎯 Real-Time Actuarial Simulator
    </h2>
    """, unsafe_allow_html=True)
    
    col1, col2 = st.columns(2)
    
    with col1:
        usia = st.slider("🎂 Age (x) - menentukan μ via Gompertz", 20, 80, 40, key="sim_age")
        mu = hitung_mu_dari_usia(usia)
        st.write(f"⚡ Force of Mortality (μ): **{mu:.6f}**")
        
        i = st.slider("💰 Interest Rate i (%)", 0.0, 15.0, 6.0, 0.5, key="sim_i")
        
        mode = st.radio(
            "Mode Perhitungan",
            ["Discrete Mode (P10)", "Continuous Mode (P11)"],
            horizontal=True,
            key="sim_mode"
        )
        
        compare_mode = st.checkbox("🔍 Comparison Mode", key="sim_compare")
    
    with col2:
        manfaat = 100000000
        survival10 = hitung_survival(mu, 10)
        harapan = hitung_harapan_hidup(mu)
        
        if "Discrete" in mode:
            premi = hitung_premi_berjangka(usia, 10, manfaat, i)
        else:
            premi = hitung_kontinyu(usia, manfaat, i)
        
        st.markdown("### Hasil Simulasi")
        st.metric("Single Premium (Rp 100jt)", f"Rp {premi:,.0f}")
        st.metric("Survival 10 years", f"{survival10:.2f}%")
        st.metric("Life Expectancy eₓ", f"{harapan:.1f} years")
        st.metric("Force of Mortality μ", f"{mu:.6f}")
    
    # Comparison Mode
    if compare_mode:
        st.markdown("---")
        st.markdown("### 📊 Comparison Mode")
        
        comp_ages = [25, 40, 60]
        comp_data = []
        for age in comp_ages:
            mu_comp = hitung_mu_dari_usia(age)
            if "Discrete" in mode:
                prem_comp = hitung_premi_berjangka(age, 10, manfaat, i)
            else:
                prem_comp = hitung_kontinyu(age, manfaat, i)
            surv_comp = hitung_survival(mu_comp, 10)
            comp_data.append({
                "Age": age,
                "μ": f"{mu_comp:.5f}",
                "Premium": f"Rp {prem_comp:,.0f}",
                "Survival": f"{surv_comp:.1f}%",
                "Risk": "High" if age > 50 else "Medium"
            })
        
        df = pd.DataFrame(comp_data)
        st.dataframe(df, use_container_width=True, hide_index=True)
    
    # Chart
    st.markdown("---")
    st.markdown("### 📈 Survival Projection")
    
    ages_proj = list(range(20, 101))
    surv_proj = []
    for a in ages_proj:
        m = hitung_mu_dari_usia(a)
        surv_proj.append(hitung_survival(m, a - usia))
    
    fig = go.Figure()
    fig.add_trace(go.Scatter(
        x=ages_proj, y=surv_proj,
        mode='lines',
        name='Survival Probability',
        line=dict(color='#FFD700', width=3),
        fill='tozeroy',
        fillcolor='rgba(255,215,0,0.1)'
    ))
    
    # Add marker for current age
    fig.add_vline(x=usia, line_dash="dash", line_color="#FF8C00")
    fig.add_annotation(x=usia, y=surv_proj[usia-20], text="Current Age", showarrow=True, arrowhead=1)
    
    fig.update_layout(
        template='plotly_dark',
        xaxis_title='Age',
        yaxis_title='Survival Probability (%)',
        height=400,
        margin=dict(l=0, r=0, t=0, b=0)
    )
    st.plotly_chart(fig, use_container_width=True)
    
    # Timeline
    st.markdown("---")
    st.markdown("### 📅 Life Projection Timeline")
    marker_pos = ((usia - 20) / 80) * 100
    
    st.markdown(f"""
    <div style="background: rgba(0,0,0,0.3); border-radius: 20px; padding: 20px; margin-top: 10px;">
        <div style="height: 8px; background: linear-gradient(90deg, #34d399, #FFD700, #ef4444); border-radius: 10px; margin: 15px 0; position: relative;">
            <div style="position: absolute; width: 16px; height: 16px; background: #FFD700; border-radius: 50%; top: -4px; left: {marker_pos}%; transform: translateX(-50%); box-shadow: 0 0 10px #FFD700; border: 2px solid white;"></div>
        </div>
        <div style="display: flex; justify-content: space-between; font-size: 0.7rem; color: #9ca3af;">
            <span>Age 20</span>
            <span>Age 40</span>
            <span>Age 60</span>
            <span>Age 80</span>
            <span>Age 100</span>
        </div>
    </div>
    """, unsafe_allow_html=True)

# ==================== SURVIVAL (P9) ====================
elif menu == "Survival (P9)":
    st.markdown("""
    <h2 style="background: linear-gradient(135deg, #fff, #FFD700); 
               -webkit-background-clip: text; 
               -webkit-text-fill-color: transparent;">
        📈 Modul P9: Survival Analysis | S(t) = e⁻ᵘᵗ
    </h2>
    """, unsafe_allow_html=True)
    
    col1, col2 = st.columns(2)
    
    with col1:
        usia = st.slider("Usia (x) - menentukan μ via Gompertz", 20, 80, 40, key="p9_age")
        t = st.slider("Periode (t) tahun", 1, 50, 10, key="p9_t")
        
        mu = hitung_mu_dari_usia(usia)
        survival = hitung_survival(mu, t)
        harapan = hitung_harapan_hidup(mu)
    
    with col2:
        st.markdown("### Hasil Analisis")
        st.metric("ₜpₓ (Survival)", f"{survival:.2f}%")
        st.metric("ₜqₓ (Mortality)", f"{100-survival:.2f}%")
        st.metric("eₓ (Life Expectancy)", f"{harapan:.1f} years")
        st.metric("μ (Force of Mortality)", f"{mu:.6f}")
    
    # Chart
    st.markdown("---")
    st.markdown("### 📊 Survival Curve")
    
    ages_p9 = list(range(0, 101))
    surv_p9 = []
    for a in ages_p9:
        m = hitung_mu_dari_usia(a)
        surv_p9.append(hitung_survival(m, a))
    
    fig = go.Figure()
    fig.add_trace(go.Scatter(
        x=ages_p9, y=surv_p9,
        mode='lines',
        name='S(x) Survival Probability',
        line=dict(color='#FFD700', width=3),
        fill='tozeroy',
        fillcolor='rgba(255,215,0,0.1)'
    ))
    
    # Mark current age and survival
    fig.add_vline(x=usia, line_dash="dash", line_color="#FF8C00")
    fig.add_annotation(x=usia, y=surv_p9[usia], text=f"Age {usia}", showarrow=True, arrowhead=1)
    
    fig.update_layout(
        template='plotly_dark',
        xaxis_title='Age',
        yaxis_title='Survival Probability (%)',
        height=400,
        margin=dict(l=0, r=0, t=0, b=0)
    )
    st.plotly_chart(fig, use_container_width=True)

# ==================== PREMIUM (P10) ====================
elif menu == "Premium (P10)":
    st.markdown("""
    <h2 style="background: linear-gradient(135deg, #fff, #FFD700); 
               -webkit-background-clip: text; 
               -webkit-text-fill-color: transparent;">
        💰 Modul P10: Premi Asuransi Berjangka Diskrit
    </h2>
    """, unsafe_allow_html=True)
    
    col1, col2 = st.columns(2)
    
    with col1:
        usia = st.slider("Usia (x) - menentukan μ", 20, 80, 35, key="p10_age")
        n = st.slider("Jangka (n) tahun", 1, 30, 10, key="p10_n")
        i = st.slider("Suku Bunga i (%)", 0.0, 15.0, 6.0, 0.5, key="p10_i")
        
        manfaat = 100000000
        mu = hitung_mu_dari_usia(usia)
        premi = hitung_premi_berjangka(usia, n, manfaat, i)
    
    with col2:
        st.markdown("### Hasil Perhitungan")
        st.metric("Premi Tunggal", f"Rp {premi:,.0f}")
        st.metric("Faktor Aktuaria A", f"{(premi/manfaat):.6f}")
        st.metric("μ (Force of Mortality)", f"{mu:.6f}")
    
    # Chart - Premium sensitivity by age
    st.markdown("---")
    st.markdown("### 📊 Premi Berdasarkan Usia")
    
    ages_p10 = list(range(20, 81))
    prem_p10 = [hitung_premi_berjangka(a, n, manfaat, i) for a in ages_p10]
    
    fig = go.Figure()
    fig.add_trace(go.Bar(
        x=ages_p10, y=prem_p10,
        marker_color='#FFD700',
        marker_line_color='#FFB800',
        marker_line_width=1
    ))
    
    fig.update_layout(
        template='plotly_dark',
        xaxis_title='Usia',
        yaxis_title='Premi (Rp)',
        height=400,
        margin=dict(l=0, r=0, t=0, b=0)
    )
    st.plotly_chart(fig, use_container_width=True)

# ==================== CONTINUOUS (P11) ====================
elif menu == "Continuous (P11)":
    st.markdown("""
    <h2 style="background: linear-gradient(135deg, #fff, #FFD700); 
               -webkit-background-clip: text; 
               -webkit-text-fill-color: transparent;">
        🌊 Modul P11: Kontinyu & Endowment
    </h2>
    """, unsafe_allow_html=True)
    
    col1, col2 = st.columns(2)
    
    with col1:
        usia = st.slider("Usia (x) - menentukan μ", 20, 80, 40, key="p11_age")
        n = st.slider("Jangka (n) tahun", 1, 30, 15, key="p11_n")
        i = st.slider("Suku Bunga i (%)", 0.0, 15.0, 6.0, 0.5, key="p11_i")
        
        manfaat = 100000000
        mu = hitung_mu_dari_usia(usia)
        delta = math.log(1 + i/100)
        kontinyu = hitung_kontinyu(usia, manfaat, i)
        endowment = hitung_endowment_murni(usia, n, manfaat, i)
    
    with col2:
        st.markdown("### Hasil Perhitungan")
        st.metric("Āₓ (Kontinyu Seumur)", f"Rp {kontinyu:,.0f}")
        st.metric("Endowment Murni", f"Rp {endowment:,.0f}")
        st.metric("Force of Interest δ", f"{delta:.6f}")
        st.metric("μ (Force of Mortality)", f"{mu:.6f}")
    
    # Chart
    st.markdown("---")
    st.markdown("### 📊 Continuous Premium by Age")
    
    ages_p11 = list(range(20, 81))
    kontinyu_vals = [hitung_kontinyu(a, manfaat, i) for a in ages_p11]
    
    fig = go.Figure()
    fig.add_trace(go.Scatter(
        x=ages_p11, y=kontinyu_vals,
        mode='lines',
        name='Continuous Premium',
        line=dict(color='#FFD700', width=3),
        fill='tozeroy',
        fillcolor='rgba(255,215,0,0.1)'
    ))
    
    fig.update_layout(
        template='plotly_dark',
        xaxis_title='Usia',
        yaxis_title='Premium (Rp)',
        height=400,
        margin=dict(l=0, r=0, t=0, b=0)
    )
    st.plotly_chart(fig, use_container_width=True)

# ==================== DATA LAB ====================
elif menu == "Data Lab":
    st.markdown("""
    <h2 style="background: linear-gradient(135deg, #fff, #FFD700); 
               -webkit-background-clip: text; 
               -webkit-text-fill-color: transparent;">
        📊 Actuarial Data Lab
    </h2>
    """, unsafe_allow_html=True)
    
    # Input Form
    with st.expander("➕ Tambah Data Baru", expanded=True):
        col1, col2, col3, col4 = st.columns(4)
        with col1:
            nama = st.text_input("Nama", placeholder="Contoh: Usia 35")
        with col2:
            usia_input = st.number_input("Usia", min_value=20, max_value=80, value=35)
        with col3:
            mu_input = st.number_input("μ", min_value=0.001, max_value=0.2, value=0.008, step=0.001, format="%.6f")
        with col4:
            premi_tahunan_input = st.number_input("Premi Tahunan", min_value=0, value=1000000, step=100000)
        
        if st.button("💾 Tambah Data", use_container_width=True):
            new_item = {
                "id": st.session_state.next_id,
                "nama": nama if nama else f"Usia {usia_input}",
                "usia": usia_input,
                "mu": mu_input,
                "premi_tahunan": premi_tahunan_input
            }
            new_item["survival10"] = hitung_survival(new_item["mu"], 10)
            new_item["premi_total"] = hitung_premi_total(new_item["mu"], new_item["usia"], new_item["premi_tahunan"])
            new_item["risk"] = tentukan_risk(new_item["survival10"])
            
            st.session_state.data_list.append(new_item)
            st.session_state.next_id += 1
            st.success("✅ Data berhasil ditambahkan!")
            st.rerun()
    
    # Calculation Type
    calc_type = st.radio(
        "Pilih Perhitungan",
        ["📈 Survival 10 Tahun", "💰 Premi (Total 10 Tahun)", "🔄 Continuous (μ & S(1))"],
        horizontal=True,
        key="calc_type"
    )
    
    if st.button("🔄 Hitung Ulang Semua Baris", use_container_width=True):
        st.session_state.current_calc_type = calc_type
        for item in st.session_state.data_list:
            item["survival10"] = hitung_survival(item["mu"], 10)
            item["premi_total"] = hitung_premi_total(item["mu"], item["usia"], item["premi_tahunan"])
            item["risk"] = tentukan_risk(item["survival10"])
        st.success("✅ Semua data berhasil dihitung ulang!")
        st.rerun()
    
    # Table
    st.markdown("---")
    
    # Search
    search = st.text_input("🔍 Cari nama / usia / risk", placeholder="Ketik untuk mencari...")
    
    df = pd.DataFrame(st.session_state.data_list)
    
    if search:
        df = df[df['nama'].str.contains(search, case=False, na=False) | 
                df['usia'].astype(str).str.contains(search, case=False, na=False)]
    
    # Select columns based on calculation type
    if calc_type == "📈 Survival 10 Tahun":
        display_cols = ['id', 'nama', 'usia', 'mu', 'survival10', 'risk']
        col_names = {
            'id': 'ID', 'nama': 'Nama', 'usia': 'Usia', 
            'mu': 'μ', 'survival10': 'Survival 10y', 'risk': 'Risk'
        }
    elif calc_type == "💰 Premi (Total 10 Tahun)":
        display_cols = ['id', 'nama', 'usia', 'mu', 'premi_total', 'risk']
        col_names = {
            'id': 'ID', 'nama': 'Nama', 'usia': 'Usia', 
            'mu': 'μ', 'premi_total': 'Premi (Total 10th)', 'risk': 'Risk'
        }
    else:
        display_cols = ['id', 'nama', 'usia', 'mu', 'survival10', 'risk']
        col_names = {
            'id': 'ID', 'nama': 'Nama', 'usia': 'Usia', 
            'mu': 'μ', 'survival10': 'S(1) Survival 1y', 'risk': 'Risk'
        }
        # Add continuous column
        df['continuous'] = df.apply(lambda row: f"μ = {row['mu']:.6f} | S(1) = {(math.exp(-row['mu'])*100):.2f}%", axis=1)
        display_cols = ['id', 'nama', 'usia', 'mu', 'continuous', 'risk']
        col_names = {
            'id': 'ID', 'nama': 'Nama', 'usia': 'Usia', 
            'mu': 'μ', 'continuous': 'Continuous (μ & S(1))', 'risk': 'Risk'
        }
    
    # Display table
    st.dataframe(
        df[display_cols].rename(columns=col_names),
        use_container_width=True,
        hide_index=True
    )
    
    # Delete functionality
    st.markdown("---")
    st.subheader("🗑️ Hapus Data")
    delete_id = st.number_input("Masukkan ID data yang akan dihapus", min_value=1, step=1)
    if st.button("🗑️ Hapus", use_container_width=True):
        for i, item in enumerate(st.session_state.data_list):
            if item["id"] == delete_id:
                del st.session_state.data_list[i]
                st.success(f"✅ Data ID {delete_id} berhasil dihapus!")
                st.rerun()
                break
        else:
            st.error(f"❌ Data ID {delete_id} tidak ditemukan!")

# ==================== KEUANGAN & INVESTASI ====================
elif menu == "Keuangan & Investasi":
    st.markdown("""
    <h2 style="background: linear-gradient(135deg, #fff, #FFD700); 
               -webkit-background-clip: text; 
               -webkit-text-fill-color: transparent;">
        💳 Pencatatan Keuangan & Investasi
    </h2>
    """, unsafe_allow_html=True)
    
    # Summary Cards
    total_income = sum(t["amount"] for t in st.session_state.transactions if t["type"] == "income")
    total_expense = sum(t["amount"] for t in st.session_state.transactions if t["type"] == "expense")
    total_investment = sum(i["amount"] for i in st.session_state.investments)
    balance = total_income - total_expense
    
    col1, col2, col3, col4 = st.columns(4)
    with col1:
        st.metric("💰 Total Pemasukan", f"Rp {total_income:,.0f}", delta=None)
    with col2:
        st.metric("💸 Total Pengeluaran", f"Rp {total_expense:,.0f}", delta=None)
    with col3:
        st.metric("📊 Saldo", f"Rp {balance:,.0f}", delta=None)
    with col4:
        st.metric("📈 Total Investasi", f"Rp {total_investment:,.0f}", delta=None)
    
    # Tabs
    tab1, tab2, tab3 = st.tabs(["💰 Kas & Transaksi", "📈 Portofolio Investasi", "🧮 Kalkulator Investasi"])
    
    # TAB 1: Cash Flow
    with tab1:
        st.markdown("### ➕ Tambah Transaksi Baru")
        col1, col2, col3, col4, col5 = st.columns(5)
        with col1:
            date = st.date_input("Tanggal", datetime.now(), key="trans_date")
        with col2:
            desc = st.text_input("Deskripsi", placeholder="Contoh: Gaji, Makan", key="trans_desc")
        with col3:
            ttype = st.selectbox("Jenis", ["income", "expense"], format_func=lambda x: "💰 Pemasukan" if x == "income" else "💸 Pengeluaran", key="trans_type")
        with col4:
            amount = st.number_input("Jumlah (Rp)", min_value=0, value=0, step=10000, key="trans_amount")
        with col5:
            category = st.selectbox("Kategori", ["Umum", "Makanan", "Transportasi", "Tagihan", "Hiburan", "Kesehatan", "Pendidikan"], key="trans_category")
        
        if st.button("💾 Tambah Transaksi", use_container_width=True):
            if desc and amount > 0:
                new_trans = {
                    "id": st.session_state.next_trans_id,
                    "date": date.strftime("%Y-%m-%d"),
                    "description": desc,
                    "type": ttype,
                    "category": category,
                    "amount": amount
                }
                st.session_state.transactions.append(new_trans)
                st.session_state.next_trans_id += 1
                st.success("✅ Transaksi berhasil ditambahkan!")
                st.rerun()
            else:
                st.error("❌ Harap isi deskripsi dan jumlah yang valid!")
        
        # Filter
        st.markdown("### 🔍 Filter Periode")
        col1, col2, col3 = st.columns(3)
        with col1:
            filter_month = st.selectbox("Bulan", ["Semua Waktu"] + ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Ags", "Sep", "Okt", "Nov", "Des"], key="filter_month")
        with col2:
            filter_year = st.selectbox("Tahun", [2024, 2025, 2026], key="filter_year")
        with col3:
            if st.button("🔍 Filter", use_container_width=True):
                pass
        
        # Display transactions
        st.markdown("### 📋 Daftar Transaksi")
        
        df_trans = pd.DataFrame(st.session_state.transactions)
        
        # Apply filters
        if filter_month != "Semua Waktu":
            month_map = {"Jan": 1, "Feb": 2, "Mar": 3, "Apr": 4, "Mei": 5, "Jun": 6, 
                        "Jul": 7, "Ags": 8, "Sep": 9, "Okt": 10, "Nov": 11, "Des": 12}
            df_trans = df_trans[pd.to_datetime(df_trans['date']).dt.month == month_map[filter_month]]
        if filter_year:
            df_trans = df_trans[pd.to_datetime(df_trans['date']).dt.year == filter_year]
        
        # Search
        search_trans = st.text_input("🔍 Cari transaksi...", key="search_trans")
        if search_trans:
            df_trans = df_trans[df_trans['description'].str.contains(search_trans, case=False, na=False)]
        
        if not df_trans.empty:
            display_cols = ['id', 'date', 'description', 'type', 'category', 'amount']
            col_names = {'id': 'ID', 'date': 'Tanggal', 'description': 'Deskripsi', 
                        'type': 'Jenis', 'category': 'Kategori', 'amount': 'Jumlah'}
            df_display = df_trans[display_cols].rename(columns=col_names)
            df_display['Jenis'] = df_display['Jenis'].apply(lambda x: "💰 Pemasukan" if x == "income" else "💸 Pengeluaran")
            df_display['Jumlah'] = df_display['Jumlah'].apply(lambda x: f"Rp {x:,.0f}")
            st.dataframe(df_display, use_container_width=True, hide_index=True)
        else:
            st.info("Tidak ada transaksi untuk filter yang dipilih")
        
        # Delete transaction
        st.markdown("---")
        col1, col2 = st.columns([1, 3])
        with col1:
            delete_id = st.number_input("Hapus ID", min_value=1, step=1, key="delete_trans_id")
        with col2:
            if st.button("🗑️ Hapus Transaksi", use_container_width=True):
                for i, t in enumerate(st.session_state.transactions):
                    if t["id"] == delete_id:
                        del st.session_state.transactions[i]
                        st.success(f"✅ Transaksi ID {delete_id} berhasil dihapus!")
                        st.rerun()
                        break
                else:
                    st.error(f"❌ Transaksi ID {delete_id} tidak ditemukan!")
    
    # TAB 2: Investment Portfolio
    with tab2:
        st.markdown("### ➕ Tambah Investasi Baru")
        col1, col2, col3, col4 = st.columns(4)
        with col1:
            inv_name = st.text_input("Nama Investasi", placeholder="Contoh: Reksadana, Saham A", key="inv_name")
        with col2:
            inv_type = st.selectbox("Jenis", ["Saham", "Reksadana", "Obligasi", "Emas", "Properti", "Crypto"], key="inv_type")
        with col3:
            inv_amount = st.number_input("Nilai Investasi (Rp)", min_value=0, value=0, step=10000, key="inv_amount")
        with col4:
            inv_date = st.date_input("Tanggal Beli", datetime.now(), key="inv_date")
        
        if st.button("💾 Tambah Investasi", use_container_width=True):
            if inv_name and inv_amount > 0:
                new_inv = {
                    "id": st.session_state.next_invest_id,
                    "name": inv_name,
                    "type": inv_type,
                    "amount": inv_amount,
                    "date": inv_date.strftime("%Y-%m-%d")
                }
                st.session_state.investments.append(new_inv)
                st.session_state.next_invest_id += 1
                st.success("✅ Investasi berhasil ditambahkan!")
                st.rerun()
            else:
                st.error("❌ Harap isi nama dan nilai investasi yang valid!")
        
        # Summary
        total_portfolio = sum(i["amount"] for i in st.session_state.investments)
        total_assets = len(st.session_state.investments)
        est_roi = (total_portfolio * 0.12 / total_portfolio * 100) if total_portfolio > 0 else 0
        
        col1, col2, col3 = st.columns(3)
        with col1:
            st.metric("Total Portofolio", f"Rp {total_portfolio:,.0f}")
        with col2:
            st.metric("Jumlah Aset", f"{total_assets}")
        with col3:
            st.metric("Estimasi ROI (thn)", f"{est_roi:.1f}%")
        
        # Display investments
        st.markdown("### 📋 Daftar Investasi")
        df_inv = pd.DataFrame(st.session_state.investments)
        
        if not df_inv.empty:
            display_cols = ['id', 'name', 'type', 'amount', 'date']
            col_names = {'id': 'ID', 'name': 'Nama', 'type': 'Jenis', 'amount': 'Nilai (Rp)', 'date': 'Tanggal Beli'}
            df_display = df_inv[display_cols].rename(columns=col_names)
            df_display['Nilai (Rp)'] = df_display['Nilai (Rp)'].apply(lambda x: f"Rp {x:,.0f}")
            st.dataframe(df_display, use_container_width=True, hide_index=True)
        else:
            st.info("Belum ada investasi")
        
        # Delete investment
        st.markdown("---")
        col1, col2 = st.columns([1, 3])
        with col1:
            delete_inv_id = st.number_input("Hapus ID Investasi", min_value=1, step=1, key="delete_inv_id")
        with col2:
            if st.button("🗑️ Hapus Investasi", use_container_width=True):
                for i, inv in enumerate(st.session_state.investments):
                    if inv["id"] == delete_inv_id:
                        del st.session_state.investments[i]
                        st.success(f"✅ Investasi ID {delete_inv_id} berhasil dihapus!")
                        st.rerun()
                        break
                else:
                    st.error(f"❌ Investasi ID {delete_inv_id} tidak ditemukan!")
        
        st.markdown("---")
        st.info("💡 **Korelasi dengan Aktuaria:** Investasi membantu perencanaan dana pensiun, mengelola risiko keuangan, dan mendukung kemampuan membayar premi asuransi jangka panjang.")
    
    # TAB 3: Investment Calculator
    with tab3:
        st.markdown("### 🧮 Kalkulator Proyeksi Investasi")
        
        col1, col2 = st.columns(2)
        with col1:
            principal = st.number_input("Modal Awal (Rp)", min_value=0, value=10000000, step=100000, key="calc_principal")
            monthly = st.number_input("Setoran Bulanan (Rp)", min_value=0, value=500000, step=50000, key="calc_monthly")
        with col2:
            annual_return = st.number_input("Return per Tahun (%)", min_value=0.0, max_value=50.0, value=12.0, step=0.5, key="calc_return") / 100
            years = st.number_input("Jangka Waktu (tahun)", min_value=1, max_value=50, value=10, step=1, key="calc_years")
        
        if st.button("📈 Hitung Proyeksi", use_container_width=True):
            total_invested = principal + (monthly * 12 * years)
            future_value = principal * math.pow(1 + annual_return, years)
            
            if monthly > 0:
                monthly_rate = annual_return / 12
                months = years * 12
                future_value += monthly * ((math.pow(1 + monthly_rate, months) - 1) / monthly_rate)
            
            profit = future_value - total_invested
            cagr = (math.pow(future_value / principal, 1/years) - 1) * 100 if principal > 0 else 0
            
            col1, col2, col3, col4 = st.columns(4)
            with col1:
                st.metric("💰 Nilai Masa Depan", f"Rp {future_value:,.0f}")
            with col2:
                st.metric("📈 Total Investasi", f"Rp {total_invested:,.0f}")
            with col3:
                st.metric("✨ Keuntungan", f"Rp {profit:,.0f}")
            with col4:
                st.metric("📊 CAGR", f"{cagr:.2f}%")
            
            # Growth Chart
            years_arr = list(range(years + 1))
            values = []
            for y in years_arr:
                val = principal * math.pow(1 + annual_return, y)
                if monthly > 0:
                    monthly_rate = annual_return / 12
                    months = y * 12
                    val += monthly * ((math.pow(1 + monthly_rate, months) - 1) / monthly_rate)
                values.append(val)
            
            fig = go.Figure()
            fig.add_trace(go.Scatter(
                x=years_arr, y=values,
                mode='lines+markers',
                name='Nilai Investasi',
                line=dict(color='#8B5CF6', width=3),
                marker=dict(size=6, color='#8B5CF6'),
                fill='tozeroy',
                fillcolor='rgba(139,92,246,0.1)'
            ))
            
            fig.update_layout(
                template='plotly_dark',
                xaxis_title='Tahun',
                yaxis_title='Nilai (Rp)',
                height=350,
                margin=dict(l=0, r=0, t=0, b=0)
            )
            st.plotly_chart(fig, use_container_width=True)
        
        st.markdown("---")
        st.caption("📐 **Rumus:** FV = P × (1+r)^n + PMT × ((1+r)^n - 1)/r | r = return per tahun, n = jumlah tahun")

# ==================== FOOTER ====================
st.markdown("---")
st.markdown("""
<div style="text-align: center; color: #6b7280; font-size: 0.7rem; padding: 20px 0;">
    Actuarial Nexus © 2024 | Ultra Premium Actuarial Intelligence Platform
</div>
""", unsafe_allow_html=True)