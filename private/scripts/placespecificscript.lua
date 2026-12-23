game:GetService("Players"):SetSaveDataUrl("{scheme}://{gamedomain}/Persistence/SetBlob.ashx?placeid={id}&userid=%d")
game:GetService("Players"):SetLoadDataUrl("{scheme}://{gamedomain}/Persistence/GetBlob.ashx?placeid={id}&userid=%d")

game:GetService("Players").PlayerAdded:connectFirst(function(player)
	player:LoadData()
end)

game:GetService("Players").PlayerRemoving:connectLast(function(player)
	player:SaveData()
end)
