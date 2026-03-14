package main

import (
	"fmt"
	"retur-system/handlers"
	"retur-system/services"
)

func main() {

	for {

		fmt.Println("\n=== Sistem Retur ===")
		fmt.Println("1. Tambah Retur")
		fmt.Println("2. Lihat Retur")
		fmt.Println("3. Total Retur")
		fmt.Println("4. Keluar")

		var pilih int

		fmt.Print("Pilih menu: ")
		fmt.Scan(&pilih)

		switch pilih {

		case 1:
			handlers.InputRetur()

		case 2:
			services.LihatRetur()

		case 3:
			services.TotalRetur()

		case 4:
			fmt.Println("Program selesai")
			return

		default:
			fmt.Println("Menu tidak tersedia")
		}

	}
}
