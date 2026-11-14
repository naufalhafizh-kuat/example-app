
import java.util.Scanner;

public class java_pertemuan8 {

    public static void main(String[] args) {

        Scanner input = new Scanner(System.in);

        Mahasiswa mhs = new Mahasiswa();

        System.out.print("Masukkan nama: ");
        mhs.nama = input.nextLine();

        System.out.print("Masukkan NIM: ");
        mhs.nim = input.nextLine();

        System.out.print("Masukkan nilai: ");
        mhs.nilai = input.nextInt();

        System.out.println("\n=== Data Mahasiswa ===");

        mhs.tampilkanData();

    }
}
