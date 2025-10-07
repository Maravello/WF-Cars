using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace WFACars
{
    public partial class Form1 : Form
    {
        public Form1()
        {
            InitializeComponent();
            ChargerTableau();
            AjouterVoiture();
            this.Icon = new Icon("D:/WFACars/WFACars/Image3.ico");
        }

        private void voiture_Click(object sender, EventArgs e)
        {
            Voiture classvoiture = new Voiture(1, "Mazzanti Eventra", "Milecavalli", "SuperCar", "Moi");
            MessageBox.Show(classvoiture.CarInformation());
        }

        private void dataGridView1_CellContentClick(object sender, DataGridViewCellEventArgs e)
        {
           
          
        }
        private void ChargerTableau()
        {
            dataGridView1.ColumnCount = 5;
            dataGridView1.Columns[0].Name = "ID";
            dataGridView1.Columns[1].Name = "Nom";
            dataGridView1.Columns[2].Name = "Modèle";
            dataGridView1.Columns[3].Name = "Status";
            dataGridView1.Columns[4].Name = "Createur";


            dataGridView1.Rows.Add(1, "Mazzanti Eventra","millecavali", "SuperCar", "Moi");
        }
        private void AjouterVoiture()
        {

        }

        private void label3_Click(object sender, EventArgs e)
        {

        }

        private void nom_TextChanged(object sender, EventArgs e)
        {

        }

        private void Submit_Click(object sender, EventArgs e)
        {
            int id = Convert.ToInt32(dataGridView1.Rows[0].Cells[0].Value) +1;
            string lenom = nom.Text;
            string lestaut = statue.Text;
            string lecreateur = createur.Text;
            string lemodele = modele.Text;
            dataGridView1.Rows.Add(id, lenom,lemodele, lestaut, lecreateur); 

        }

        private void button1_Click(object sender, EventArgs e)
        {

        }

        private void pictureBox1_Click(object sender, EventArgs e)
        {

        }

        private void label6_Click(object sender, EventArgs e)
        {

        }

        private void Form1_Load(object sender, EventArgs e)
        {

        }
    }
}
