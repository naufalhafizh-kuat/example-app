
import java.util.Scanner;

public class java_UTS_NAUFAL {

    public static void main(String[] args) {
        Scanner input = new Scanner(System.in);

        System.out.print("Masukkan jumlah transaksi: ");
        int jumlah = Integer.parseInt(input.nextLine());

        String[] nama = new String[jumlah];
        String[] plat = new String[jumlah];
        String[] jenis = new String[jumlah];
        int[] tarif = new int[jumlah];
        int[] lama = new int[jumlah];
        int[] total = new int[jumlah];
        String[] kategori = new String[jumlah];

        for (int i = 0; i < jumlah; i++) {
            System.out.println("\nMasukkan data rental ke-" + (i + 1));
            System.out.print("Nama Penyewa          : ");
            nama[i] = input.nextLine();
            System.out.print("Plat Nomor            : ");
            plat[i] = input.nextLine();
            System.out.print("Jenis (Mobil/Motor)   : ");
            jenis[i] = input.nextLine();
            System.out.print("Tarif/Hari            : ");
            tarif[i] = Integer.parseInt(input.nextLine());
            System.out.print("Lama Sewa (Hari)      : ");
            lama[i] = Integer.parseInt(input.nextLine());

            total[i] = tarif[i] * lama[i];

            switch (lama[i]) {
                case 1:
                case 2:
                    kategori[i] = "Pelanggan Harian";
                    break;
                case 3:
                case 4:
                case 5:
                case 6:
                    kategori[i] = "Pelanggan Reguler";
                    break;
                default: // 7 hari atau lebih
                    kategori[i] = "Pelanggan VIP (Diskon Tambahan)";
                    break;
            }
        }

        System.out.println("\n=== DATA TRANSAKSI RENTAL ===");
        for (int i = 0; i < jumlah; i++) {
            System.out.println("Nama Penyewa : " + nama[i]);
            System.out.println("Plat Nomor   : " + plat[i]);
            System.out.println("jenis        : " + jenis[i]);
            System.err.println("Total Biaya  : " + total[i]);
            System.err.println("Kategori     : " + kategori[i]);
            System.out.println();
        }
    }
}
