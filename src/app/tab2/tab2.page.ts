import { Component } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { AlertController } from '@ionic/angular';

@Component({
  selector: 'app-tab2',
  templateUrl: 'tab2.page.html',
  styleUrls: ['tab2.page.scss'],
  standalone: false,
})
export class Tab2Page {
  form = {
    nama_barang: '',
    kategori: '',
    kondisi: '',
    tanggal_masuk: '',
    keterangan: '',
    jumlah: null,
    lokasi: ''
  };

  constructor(private http: HttpClient, private alertCtrl: AlertController) {}

  async submitForm() {
    this.http.post('https://thesam.ti-zone.io/add_barang.php', this.form).subscribe(async (res: any) => {
      const alert = await this.alertCtrl.create({
        header: 'Info',
        message: 'Barang berhasil ditambahkan',
        buttons: ['OK'],
      });
      await alert.present();
      this.form = {
        nama_barang: '',
        kategori: '',
        kondisi: '',
        tanggal_masuk: '',
        keterangan: '',
        jumlah: null,
        lokasi: ''
      };
    });
  }
}
