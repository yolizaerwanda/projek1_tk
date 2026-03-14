package services

import (
	"fmt"
	"retur-system/data"
	"retur-system/models"
)

func TambahRetur(r models.Retur) {
	data.DataRetur = append(data.DataRetur, r)
}

func LihatRetur() {

	if len(data.DataRetur) == 0 {
		fmt.Println("Belum ada data retur")
		return
	}

	for _, r := range data.DataRetur {

		fmt.Println("ID:", r.ID)
		fmt.Println("Sales:", r.Sales)
		fmt.Println("Produk:", r.Produk)
		fmt.Println("Jumlah:", r.Jumlah)
		fmt.Println("-------------------")
	}
}

func TotalRetur() {

	total := 0

	for _, r := range data.DataRetur {
		total += r.Jumlah
	}

	fmt.Println("Total Retur:", total)
}
