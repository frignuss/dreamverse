local Players = game:GetService("Players")
local TweenService = game:GetService("TweenService")

local WorldBuilder = require(script.Parent:WaitForChild("WorldBuilder"))

local FollowerService = {}

local rng = Random.new(26052026)

local function tweenModel(model: Model, targetCFrame: CFrame)
	if model:GetAttribute("Roaming") == true or model:GetAttribute("Alive") ~= true then
		return
	end

	model:SetAttribute("Roaming", true)

	local cframeValue = Instance.new("CFrameValue")
	cframeValue.Value = model:GetPivot()

	local connection = cframeValue:GetPropertyChangedSignal("Value"):Connect(function()
		if model.Parent then
			model:PivotTo(cframeValue.Value)
		end
	end)

	local tween = TweenService:Create(
		cframeValue,
		TweenInfo.new(rng:NextNumber(1.1, 2.0), Enum.EasingStyle.Sine, Enum.EasingDirection.InOut),
		{ Value = targetCFrame }
	)

	tween.Completed:Connect(function()
		connection:Disconnect()
		cframeValue:Destroy()
		if model.Parent then
			model:SetAttribute("Roaming", false)
		end
	end)

	tween:Play()
end

local function roamFollowers()
	local folder = WorldBuilder.getFolder("Followers")
	if not folder then
		return
	end

	for _, follower in folder:GetChildren() do
		if follower:IsA("Model") and follower:GetAttribute("Alive") == true and rng:NextNumber() < 0.35 then
			local currentPosition = follower:GetPivot().Position
			local offset = Vector3.new(rng:NextNumber(-7, 7), 0, rng:NextNumber(-7, 7))
			local targetPosition = WorldBuilder.clampToIsland(currentPosition + offset)
			local lookAt = targetPosition + Vector3.new(offset.X, 0, offset.Z)
			tweenModel(follower, CFrame.lookAt(targetPosition + Vector3.new(0, 1.2, 0), lookAt))
		end
	end
end

local function generateFaith()
	for _, player in Players:GetPlayers() do
		local population = player:GetAttribute("Population") or 0
		local currentFaith = player:GetAttribute("Faith") or 0
		player:SetAttribute("Faith", currentFaith + math.max(1, math.floor(population / 6)))
	end
end

function FollowerService.start()
	task.spawn(function()
		while true do
			task.wait(1.4)
			roamFollowers()
		end
	end)

	task.spawn(function()
		while true do
			task.wait(7)
			generateFaith()
		end
	end)

	print("[Godlands] FollowerService ready")
end

return FollowerService
